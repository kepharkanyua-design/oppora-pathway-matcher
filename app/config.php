<?php
declare(strict_types=1);

// Local XAMPP defaults. Override with environment variables on a hosted server.
define('APP_NAME', 'Oppora');
define('APP_ENV', getenv('OPPORA_ENV') ?: 'local');
define('DB_HOST', getenv('OPPORA_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('OPPORA_DB_PORT') ?: '3306');
define('DB_NAME', getenv('OPPORA_DB_NAME') ?: 'oppora');
// The Windows installer writes app/config.local.php with a least-privilege local DB account.
// Environment variables take precedence for hosted deployments.
$localDbConfig = [];
$localDbConfigPath = __DIR__ . '/config.local.php';
if (is_file($localDbConfigPath)) {
    $loadedDbConfig = require $localDbConfigPath;
    if (is_array($loadedDbConfig)) $localDbConfig = $loadedDbConfig;
}
define('DB_USER', getenv('OPPORA_DB_USER') ?: ($localDbConfig['db_user'] ?? 'root'));
define('DB_PASS', getenv('OPPORA_DB_PASS') ?: ($localDbConfig['db_pass'] ?? ''));
define('SESSION_TIMEOUT', (int)(getenv('OPPORA_SESSION_TIMEOUT') ?: 1800)); // 30 minutes
define('MAX_SLIP_BYTES', 2 * 1024 * 1024); // Chapter 5 specifies 2 MB
define('UPLOAD_DIR', dirname(__DIR__) . '/storage/uploads');
