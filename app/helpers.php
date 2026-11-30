<?php
declare(strict_types=1);

// Lightweight fallbacks keep local CLI checks working on PHP builds without mbstring.
if (!function_exists('mb_strtolower')) { function mb_strtolower(string $s, ?string $encoding = null): string { return strtolower($s); } }
if (!function_exists('mb_strlen')) { function mb_strlen(string $s, ?string $encoding = null): int { return strlen($s); } }
if (!function_exists('mb_substr')) { function mb_substr(string $s, int $start, ?int $length = null, ?string $encoding = null): string { return $length === null ? substr($s, $start) : substr($s, $start, $length); } }
if (!function_exists('mb_strimwidth')) { function mb_strimwidth(string $s, int $start, int $width, string $trimMarker = '', ?string $encoding = null): string { $part = substr($s, $start, $width); return strlen($s) > $start + $width ? $part . $trimMarker : $part; } }

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function go(string $page, array $params = []): never
{
    $params = ['page' => $page] + $params;
    header('Location: ?' . http_build_query($params));
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flash(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $sent = (string)($_POST['csrf_token'] ?? '');
    $known = (string)($_SESSION['csrf_token'] ?? '');
    if ($sent === '' || $known === '' || !hash_equals($known, $sent)) {
        http_response_code(419);
        exit('Your form session expired. Go back, refresh the page and try again.');
    }
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): array
{
    $user = current_user();
    if (!$user) {
        flash('warning', 'Please log in to continue.');
        go('login');
    }
    return $user;
}

function require_role(string $role): array
{
    $user = require_login();
    if (($user['role'] ?? '') !== $role) {
        flash('danger', 'You do not have permission to open that page.');
        go(($user['role'] ?? '') === 'admin' ? 'admin-dashboard' : 'dashboard');
    }
    return $user;
}

function student_id(): int
{
    $user = require_role('student');
    return (int)$user['student_id'];
}

function grade_order(): array
{
    return ['A','A-','B+','B','B-','C+','C','C-','D+','D','D-','E'];
}

function grade_points(string $code): ?int
{
    $map = ['A'=>12,'A-'=>11,'B+'=>10,'B'=>9,'B-'=>8,'C+'=>7,'C'=>6,'C-'=>5,'D+'=>4,'D'=>3,'D-'=>2,'E'=>1];
    return $map[strtoupper(trim($code))] ?? null;
}

function grade_name(?string $grade): string
{
    return $grade ? strtoupper($grade) : 'Not entered';
}

function csv_tags(string $value, int $limit = 12): array
{
    $items = preg_split('/[,;\n]+/', $value) ?: [];
    $clean = [];
    foreach ($items as $item) {
        $item = trim(preg_replace('/\s+/', ' ', strip_tags($item)) ?? '');
        if ($item === '') continue;
        $key = mb_strtolower($item);
        if (!isset($clean[$key])) $clean[$key] = mb_substr($item, 0, 80);
        if (count($clean) >= $limit) break;
    }
    return array_values($clean);
}

function json_tags(?string $json): array
{
    if (!$json) return [];
    $decoded = json_decode($json, true);
    return is_array($decoded) ? array_values(array_filter($decoded, 'is_string')) : [];
}

function tag_match_score(array $studentTags, array $programmeTags): float
{
    if (!$studentTags) return 0.0;
    $target = array_map('mb_strtolower', $programmeTags);
    $matches = 0;
    foreach ($studentTags as $tag) if (in_array(mb_strtolower($tag), $target, true)) $matches++;
    return 100 * $matches / count($studentTags);
}

function format_date(?string $date): string
{
    if (!$date) return '—';
    $time = strtotime($date);
    return $time ? date('d M Y', $time) : '—';
}

function require_valid_date(string $value, string $fallback): string
{
    $d = DateTime::createFromFormat('Y-m-d', $value);
    return $d && $d->format('Y-m-d') === $value ? $value : $fallback;
}

function verification_status(?string $date): string
{
    if (!$date) return 'unverified';
    $time = strtotime($date);
    if ($time === false) return 'unverified';
    return $time < strtotime('-365 days') ? 'stale' : 'recent';
}

function not_found(): never
{
    http_response_code(404);
    require __DIR__ . '/pages/not-found.php';
    exit;
}

function audit_admin_change(PDO $pdo, string $entity, int $id, string $action, ?array $before, ?array $after): void
{
    $user = current_user();
    if (!$user || ($user['role'] ?? '') !== 'admin') return;
    $allowedEntities = ['institution','programme','requirement','opportunity'];
    $allowedActions = ['created','updated','archived','deleted'];
    if (!in_array($entity,$allowedEntities,true) || !in_array($action,$allowedActions,true)) return;
    $q=$pdo->prepare('INSERT INTO programme_audit_log(admin_account_id,entity_type,entity_id,action_type,before_data,after_data) VALUES(?,?,?,?,?,?)');
    $q->execute([(int)$user['account_id'],$entity,$id,$action,$before?json_encode($before,JSON_UNESCAPED_UNICODE):null,$after?json_encode($after,JSON_UNESCAPED_UNICODE):null]);
}
