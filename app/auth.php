<?php
declare(strict_types=1);

function register_student(PDO $pdo, string $name, string $email, string $password): void
{
    $name = trim($name);
    $email = mb_strtolower(trim($email));
    if ($name === '' || mb_strlen($name) < 2) throw new RuntimeException('Enter your full name.');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Enter a valid email address.');
    if (strlen($password) < 8) throw new RuntimeException('Password must be at least 8 characters.');
    $exists = $pdo->prepare('SELECT account_id FROM accounts WHERE email = ?');
    $exists->execute([$email]);
    if ($exists->fetch()) throw new RuntimeException('An account with this email already exists. Please log in.');
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('INSERT INTO accounts (email, password_hash, role) VALUES (?, ?, \'student\')');
        $stmt->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);
        $accountId = (int)$pdo->lastInsertId();
        $profile = $pdo->prepare('INSERT INTO students (account_id, full_name) VALUES (?, ?)');
        $profile->execute([$accountId, $name]);
        $pdo->commit();
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $ex;
    }
}

function login_account(PDO $pdo, string $email, string $password, ?string $expectedRole = null): void
{
    $email = mb_strtolower(trim($email));
    $stmt = $pdo->prepare('SELECT a.account_id, a.email, a.password_hash, a.role, s.student_id, s.full_name FROM accounts a LEFT JOIN students s ON s.account_id = a.account_id WHERE a.email = ? AND a.is_active = 1 LIMIT 1');
    $stmt->execute([$email]);
    $account = $stmt->fetch();
    if (!$account || !password_verify($password, $account['password_hash'])) {
        $attempts = (int)($_SESSION['login_attempts'] ?? 0) + 1;
        $_SESSION['login_attempts'] = $attempts;
        if ($attempts >= 8) {
            $_SESSION['login_locked_until'] = time() + 300;
            $_SESSION['login_attempts'] = 0;
        }
        throw new RuntimeException('Invalid email or password.');
    }
    if ($expectedRole !== null && !in_array($expectedRole, ['student', 'admin'], true)) throw new RuntimeException('Choose a valid account type.');
    if ($expectedRole !== null && $account['role'] !== $expectedRole) {
        $correctRole = $account['role'] === 'admin' ? 'administrator' : 'student';
        throw new RuntimeException('This account is registered as a ' . $correctRole . '. Please use the ' . $correctRole . ' sign-in option.');
    }
    if ($account['role'] === 'student' && empty($account['student_id'])) throw new RuntimeException('This student account is incomplete. Contact the administrator.');
    if (password_needs_rehash((string)$account['password_hash'], PASSWORD_DEFAULT)) {
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $pdo->prepare('UPDATE accounts SET password_hash=? WHERE account_id=?')->execute([$newHash, (int)$account['account_id']]);
    }
    session_regenerate_id(true);
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    unset($account['password_hash']);
    $_SESSION['user'] = $account;
    $_SESSION['last_activity'] = time();
    $_SESSION['login_attempts'] = 0;
    $pdo->prepare('UPDATE accounts SET last_login_at = CURRENT_TIMESTAMP WHERE account_id = ?')->execute([$account['account_id']]);
}
