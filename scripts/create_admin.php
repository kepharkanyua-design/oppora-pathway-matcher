<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/database.php';

if (PHP_SAPI !== 'cli') { http_response_code(403); exit("CLI only.\n"); }
// The Windows setup helper passes credentials through process environment
// variables so the password is not written into the command line. Direct CLI
// arguments remain supported for manual provisioning.
$email = getenv('OPPORA_ADMIN_EMAIL') ?: ($argv[1] ?? '');
$password = getenv('OPPORA_ADMIN_PASSWORD') ?: ($argv[2] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
    fwrite(STDERR, "Usage: php scripts/create_admin.php admin@example.com 'AtLeast12Characters!'\n");
    exit(1);
}
try {
    $pdo = db();
    $stmt = $pdo->prepare("INSERT INTO accounts (email,password_hash,role) VALUES (?,?,'admin') ON DUPLICATE KEY UPDATE password_hash=VALUES(password_hash), role='admin', is_active=1");
    $stmt->execute([mb_strtolower($email), password_hash($password, PASSWORD_BCRYPT)]);
    echo "Administrator account provisioned for {$email}. Keep the password private.\n";
} catch (Throwable $e) {
    fwrite(STDERR, "Could not create administrator: " . $e->getMessage() . "\n");
    exit(1);
}
