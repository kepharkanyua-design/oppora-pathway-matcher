<?php
declare(strict_types=1);

function register_student(PDO $pdo, string $name, string $email, string $password, string $ageGroup, bool $privacyAcknowledged, string $guardianEmail = ''): void
{
    $name = trim($name);
    $email = mb_strtolower(trim($email));
    if ($name === '' || mb_strlen($name) < 2) throw new RuntimeException('Enter your full name.');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Enter a valid email address.');
    if (strlen($password) < 8) throw new RuntimeException('Password must be at least 8 characters.');
    if (!$privacyAcknowledged) throw new RuntimeException('Read and acknowledge the current privacy information before creating an account.');
    if (!in_array($ageGroup, ['adult', 'minor'], true)) throw new RuntimeException('Confirm whether you are 18 or older.');
    $guardianEmail = mb_strtolower(trim($guardianEmail));
    if ($ageGroup === 'minor') {
        if (!filter_var($guardianEmail, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Enter a valid parent or guardian email address.');
        if ($guardianEmail === $email) throw new RuntimeException('Use a parent or guardian email address different from your own.');
        assert_account_email_ready();
    }
    $exists = $pdo->prepare('SELECT account_id FROM accounts WHERE email = ?');
    $exists->execute([$email]);
    if ($exists->fetch()) throw new RuntimeException('An account with this email already exists. Please log in.');
    $pdo->beginTransaction();
    try {
        $isActive = $ageGroup === 'adult' ? 1 : 0;
        $stmt = $pdo->prepare('INSERT INTO accounts (email, password_hash, role, is_active, age_group, age_confirmed_at, privacy_acknowledged_at) VALUES (?, ?, \'student\', ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)');
        $stmt->execute([$email, password_hash($password, PASSWORD_DEFAULT), $isActive, $ageGroup]);
        $accountId = (int)$pdo->lastInsertId();
        $profile = $pdo->prepare('INSERT INTO students (account_id, full_name) VALUES (?, ?)');
        $profile->execute([$accountId, $name]);

        if ($ageGroup === 'minor') {
            $token = bin2hex(random_bytes(32));
            $studentId = (int)$pdo->lastInsertId();
            $consent = $pdo->prepare('INSERT INTO student_guardian_consents (student_id, guardian_email, token_hash, expires_at) VALUES (?, ?, ?, DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 48 HOUR))');
            $consent->execute([$studentId, $guardianEmail, hash('sha256', $token)]);
            $url = account_email_url('guardian-consent', ['token' => $token]);
            $body = "A student has requested an Oppora account and listed you as their parent or guardian.\n\nReview the prototype privacy information, then confirm or decline this request:\n{$url}\n\nThis link expires in 48 hours. If you did not expect this message, you can ignore it.";
            send_account_email($guardianEmail, 'Confirm an Oppora student account', $body);
        }

        $pdo->commit();
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $ex;
    }
}

function login_account(PDO $pdo, string $email, string $password, ?string $expectedRole = null): void
{
    $email = mb_strtolower(trim($email));
    $stmt = $pdo->prepare('SELECT a.account_id, a.email, a.password_hash, a.role, a.is_active, a.age_group, s.student_id, s.full_name FROM accounts a LEFT JOIN students s ON s.account_id = a.account_id WHERE a.email = ? LIMIT 1');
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
    if (!(int)$account['is_active']) {
        if ($account['role'] === 'student' && $account['age_group'] === 'minor') {
            throw new RuntimeException('This account is waiting for parent or guardian confirmation. Ask them to use the email link.');
        }
        throw new RuntimeException('This account is not active. Contact the system administrator.');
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

function request_password_reset(PDO $pdo, string $email): void
{
    assert_account_email_ready();
    $email = mb_strtolower(trim($email));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return;

    $accountQuery = $pdo->prepare('SELECT account_id FROM accounts WHERE email = ? AND is_active = 1 LIMIT 1');
    $accountQuery->execute([$email]);
    $accountId = $accountQuery->fetchColumn();
    if (!$accountId) return;
    $accountId = (int)$accountId;

    $attempts = $pdo->prepare('SELECT COUNT(*) FROM password_reset_tokens WHERE account_id = ? AND created_at >= DATE_SUB(CURRENT_TIMESTAMP, INTERVAL 15 MINUTE)');
    $attempts->execute([$accountId]);
    if ((int)$attempts->fetchColumn() >= 3) return;

    $token = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $token);
    $pdo->beginTransaction();
    try {
        $pdo->prepare('DELETE FROM password_reset_tokens WHERE account_id = ? AND created_at < DATE_SUB(CURRENT_TIMESTAMP, INTERVAL 30 DAY)')->execute([$accountId]);
        $pdo->prepare('UPDATE password_reset_tokens SET used_at = CURRENT_TIMESTAMP WHERE account_id = ? AND used_at IS NULL')->execute([$accountId]);
        $insert = $pdo->prepare('INSERT INTO password_reset_tokens (account_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 1 HOUR))');
        $insert->execute([$accountId, $tokenHash]);
        $pdo->commit();
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $ex;
    }

    try {
        $url = account_email_url('reset-password', ['token' => $token]);
        $body = "We received a request to reset the password for your Oppora account.\n\nSet a new password using this link within one hour:\n{$url}\n\nIf you did not request this change, ignore this message. Your password will not change.";
        send_account_email($email, 'Reset your Oppora password', $body);
    } catch (Throwable $ex) {
        $pdo->prepare('DELETE FROM password_reset_tokens WHERE token_hash = ? AND used_at IS NULL')->execute([$tokenHash]);
        throw $ex;
    }
}

function active_password_reset(PDO $pdo, string $token): ?array
{
    if (!preg_match('/\A[a-f0-9]{64}\z/', $token)) return null;
    $query = $pdo->prepare('SELECT t.token_id, t.account_id, a.email FROM password_reset_tokens t JOIN accounts a ON a.account_id = t.account_id WHERE t.token_hash = ? AND t.used_at IS NULL AND t.expires_at > CURRENT_TIMESTAMP AND a.is_active = 1 LIMIT 1');
    $query->execute([hash('sha256', $token)]);
    return $query->fetch() ?: null;
}

function reset_account_password(PDO $pdo, string $token, string $password): void
{
    if (strlen($password) < 8) throw new RuntimeException('Password must be at least 8 characters.');
    if (!preg_match('/\A[a-f0-9]{64}\z/', $token)) throw new RuntimeException('This reset link is invalid or has expired. Request a new one.');

    $pdo->beginTransaction();
    try {
        $query = $pdo->prepare('SELECT t.account_id FROM password_reset_tokens t JOIN accounts a ON a.account_id = t.account_id WHERE t.token_hash = ? AND t.used_at IS NULL AND t.expires_at > CURRENT_TIMESTAMP AND a.is_active = 1 LIMIT 1 FOR UPDATE');
        $query->execute([hash('sha256', $token)]);
        $accountId = $query->fetchColumn();
        if (!$accountId) throw new RuntimeException('This reset link is invalid or has expired. Request a new one.');

        $pdo->prepare('UPDATE accounts SET password_hash = ? WHERE account_id = ?')->execute([password_hash($password, PASSWORD_DEFAULT), (int)$accountId]);
        $pdo->prepare('UPDATE password_reset_tokens SET used_at = CURRENT_TIMESTAMP WHERE account_id = ? AND used_at IS NULL')->execute([(int)$accountId]);
        $pdo->commit();
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $ex;
    }
}

function active_guardian_consent(PDO $pdo, string $token): ?array
{
    if (!preg_match('/\A[a-f0-9]{64}\z/', $token)) return null;
    $query = $pdo->prepare('SELECT c.consent_id, c.student_id, c.guardian_email, s.full_name FROM student_guardian_consents c JOIN students s ON s.student_id = c.student_id JOIN accounts a ON a.account_id = s.account_id WHERE c.token_hash = ? AND c.confirmed_at IS NULL AND c.expires_at > CURRENT_TIMESTAMP AND a.is_active = 0 AND a.age_group = \'minor\' LIMIT 1');
    $query->execute([hash('sha256', $token)]);
    return $query->fetch() ?: null;
}

function confirm_guardian_consent(PDO $pdo, string $token): void
{
    if (!preg_match('/\A[a-f0-9]{64}\z/', $token)) throw new RuntimeException('This confirmation link is invalid or has expired.');
    $pdo->beginTransaction();
    try {
        $query = $pdo->prepare('SELECT c.student_id FROM student_guardian_consents c JOIN students s ON s.student_id = c.student_id JOIN accounts a ON a.account_id = s.account_id WHERE c.token_hash = ? AND c.confirmed_at IS NULL AND c.expires_at > CURRENT_TIMESTAMP AND a.is_active = 0 AND a.age_group = \'minor\' LIMIT 1 FOR UPDATE');
        $query->execute([hash('sha256', $token)]);
        $studentId = $query->fetchColumn();
        if (!$studentId) throw new RuntimeException('This confirmation link is invalid or has expired.');

        $pdo->prepare('UPDATE student_guardian_consents SET confirmed_at = CURRENT_TIMESTAMP WHERE student_id = ? AND confirmed_at IS NULL')->execute([(int)$studentId]);
        $pdo->prepare('UPDATE accounts a JOIN students s ON s.account_id = a.account_id SET a.is_active = 1 WHERE s.student_id = ? AND a.age_group = \'minor\' AND a.is_active = 0')->execute([(int)$studentId]);
        $pdo->commit();
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $ex;
    }
}

function decline_guardian_consent(PDO $pdo, string $token): void
{
    if (!preg_match('/\A[a-f0-9]{64}\z/', $token)) throw new RuntimeException('This confirmation link is invalid or has expired.');
    $pdo->beginTransaction();
    try {
        $query = $pdo->prepare('SELECT s.account_id FROM student_guardian_consents c JOIN students s ON s.student_id = c.student_id JOIN accounts a ON a.account_id = s.account_id WHERE c.token_hash = ? AND c.confirmed_at IS NULL AND c.expires_at > CURRENT_TIMESTAMP AND a.is_active = 0 AND a.age_group = \'minor\' LIMIT 1 FOR UPDATE');
        $query->execute([hash('sha256', $token)]);
        $accountId = $query->fetchColumn();
        if (!$accountId) throw new RuntimeException('This confirmation link is invalid or has expired.');

        $pdo->prepare('DELETE FROM accounts WHERE account_id = ? AND is_active = 0 AND age_group = \'minor\'')->execute([(int)$accountId]);
        $pdo->commit();
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $ex;
    }
}

function resend_guardian_consent(PDO $pdo, string $email, string $password): void
{
    assert_account_email_ready();
    $email = mb_strtolower(trim($email));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return;

    $pdo->beginTransaction();
    try {
        $query = $pdo->prepare('SELECT a.account_id, a.password_hash, s.full_name, c.consent_id, c.guardian_email, TIMESTAMPDIFF(SECOND, c.requested_at, CURRENT_TIMESTAMP) AS seconds_since_request FROM accounts a JOIN students s ON s.account_id = a.account_id JOIN student_guardian_consents c ON c.student_id = s.student_id WHERE a.email = ? AND a.role = \'student\' AND a.age_group = \'minor\' AND a.is_active = 0 AND c.confirmed_at IS NULL LIMIT 1 FOR UPDATE');
        $query->execute([$email]);
        $request = $query->fetch();
        if (!$request || !password_verify($password, $request['password_hash'])) {
            $pdo->commit();
            return;
        }
        if ((int)$request['seconds_since_request'] < 900) {
            $pdo->commit();
            return;
        }

        $token = bin2hex(random_bytes(32));
        $update = $pdo->prepare('UPDATE student_guardian_consents SET token_hash = ?, requested_at = CURRENT_TIMESTAMP, expires_at = DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 48 HOUR) WHERE consent_id = ? AND confirmed_at IS NULL');
        $update->execute([hash('sha256', $token), (int)$request['consent_id']]);
        $url = account_email_url('guardian-consent', ['token' => $token]);
        $body = "A student has requested an Oppora account and listed you as their parent or guardian.\n\nReview the prototype privacy information, then confirm or decline this request:\n{$url}\n\nThis link expires in 48 hours. If you did not expect this message, you can ignore it.";
        send_account_email((string)$request['guardian_email'], 'Confirm an Oppora student account', $body);
        $pdo->commit();
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $ex;
    }
}
