# Oppora first-time setup for Windows + XAMPP.
# Run setup_windows.bat after extracting this folder into an XAMPP htdocs folder.
$ErrorActionPreference = 'Stop'
$ProjectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
$projectHtdocs = Split-Path -Parent $ProjectRoot
$projectXamppRoot = Split-Path -Parent $projectHtdocs
$xamppRoot = $null

if ((Test-Path (Join-Path $projectXamppRoot 'mysql\bin\mysql.exe')) -and
    (Test-Path (Join-Path $projectXamppRoot 'php\php.exe'))) {
    $xamppRoot = $projectXamppRoot
} elseif ((Test-Path 'C:\xampp\mysql\bin\mysql.exe') -and
    (Test-Path 'C:\xampp\php\php.exe')) {
    $xamppRoot = 'C:\xampp'
} else {
    $xamppRoot = Read-Host 'Enter your XAMPP installation folder (example: C:\xampp)'
}

function Convert-SecureStringToPlainText([Security.SecureString]$SecureValue) {
    $ptr = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($SecureValue)
    try { return [Runtime.InteropServices.Marshal]::PtrToStringBSTR($ptr) }
    finally { [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($ptr) }
}

function Invoke-MySql([string]$Sql, [switch]$Quiet) {
    if ($Quiet) {
        $result = & $script:mysqlExe --host=127.0.0.1 --port=3306 --user=root --batch --skip-column-names -e $Sql 2>$null
        if ($LASTEXITCODE -ne 0) { throw 'Could not connect to MySQL. Make sure MySQL is running and the root password is correct.' }
        return ($result | Out-String).Trim()
    }
    $proc = New-Object System.Diagnostics.Process
    $proc.StartInfo.FileName = $script:mysqlExe
    $proc.StartInfo.Arguments = '--host=127.0.0.1 --port=3306 --user=root --default-character-set=utf8mb4'
    $proc.StartInfo.UseShellExecute = $false
    $proc.StartInfo.RedirectStandardInput = $true
    if (-not $proc.Start()) { throw 'Could not start the MySQL client.' }
    $proc.StandardInput.Write($Sql)
    $proc.StandardInput.Close()
    $proc.WaitForExit()
    if ($proc.ExitCode -ne 0) { throw 'Database import failed. Review the MySQL error shown above.' }
}

try {
    Write-Host ''
    Write-Host '==========================================' -ForegroundColor Cyan
    Write-Host '       OPPORA - WINDOWS FIRST SETUP' -ForegroundColor Cyan
    Write-Host '==========================================' -ForegroundColor Cyan
    Write-Host ''

    foreach ($required in @('database\schema.sql','database\demo_seed.sql','database\migrations\002_pathway_enhancements.sql','database\migrations\003_account_email_flows.sql','scripts\create_admin.php','tests\smoke.php')) {
        if (-not (Test-Path (Join-Path $ProjectRoot $required))) { throw "Missing project file: $required. Extract the complete Oppora ZIP first." }
    }

    $script:mysqlExe = Join-Path $xamppRoot 'mysql\bin\mysql.exe'
    $phpExe = Join-Path $xamppRoot 'php\php.exe'
    $controlExe = Join-Path $xamppRoot 'xampp-control.exe'
    if (-not (Test-Path $script:mysqlExe)) { throw "mysql.exe was not found at $script:mysqlExe. Check your XAMPP folder." }
    if (-not (Test-Path $phpExe)) { throw "php.exe was not found at $phpExe. Check your XAMPP folder." }

    $phpModules = & $phpExe -m
    if ($LASTEXITCODE -ne 0) { throw 'Could not run the XAMPP PHP command line.' }
    foreach ($module in @('pdo_mysql','fileinfo','mbstring')) {
        if (-not ($phpModules -contains $module)) {
            $phpIniPath = Join-Path $xamppRoot 'php\php.ini'
            throw "PHP extension '$module' is not enabled. Open $phpIniPath, enable extension=$module, save the file, restart Apache, then run setup again."
        }
    }

    $htdocs = Join-Path $xamppRoot 'htdocs'
    $htdocsPrefix = $htdocs.TrimEnd('\') + '\'
    if (-not $ProjectRoot.StartsWith($htdocsPrefix, [StringComparison]::OrdinalIgnoreCase)) {
        Write-Warning "Oppora is outside this XAMPP htdocs folder: $htdocs"
    }

    Write-Host 'Enter your MySQL root password. On a new XAMPP installation this is usually blank.'
    $mysqlSecure = Read-Host 'MySQL root password (press Enter if blank)' -AsSecureString
    $env:MYSQL_PWD = Convert-SecureStringToPlainText $mysqlSecure

    try {
        try { $version = Invoke-MySql 'SELECT VERSION();' -Quiet }
        catch {
            Write-Warning 'MySQL is not responding. I will open the XAMPP Control Panel.'
            if (Test-Path $controlExe) { Start-Process $controlExe }
            Read-Host 'Click Start beside MySQL in XAMPP. When MySQL is green, return here and press Enter'
            $version = Invoke-MySql 'SELECT VERSION();' -Quiet
        }
        Write-Host "Connected to MySQL $version" -ForegroundColor Green

        $existing = Invoke-MySql "SELECT COUNT(*) FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME='oppora';" -Quiet
        if ($existing -eq '1') {
            Write-Warning 'An oppora database already exists. schema.sql drops and recreates Oppora tables, so existing Oppora records will be erased.'
            $confirm = Read-Host 'Type RESET OPPORA to replace the existing Oppora database tables'
            if ($confirm -cne 'RESET OPPORA') { throw 'Setup cancelled to protect the existing database.' }
        }

        Write-Host 'Importing Oppora database structure and demonstration records...'
        $schema = [IO.File]::ReadAllText((Join-Path $ProjectRoot 'database\schema.sql'))
        $seed = [IO.File]::ReadAllText((Join-Path $ProjectRoot 'database\demo_seed.sql'))
        $enhancements = [IO.File]::ReadAllText((Join-Path $ProjectRoot 'database\migrations\002_pathway_enhancements.sql'))
        $accountFlows = [IO.File]::ReadAllText((Join-Path $ProjectRoot 'database\migrations\003_account_email_flows.sql'))
        Invoke-MySql ($schema + "`r`n" + $seed + "`r`n" + $enhancements + "`r`n" + $accountFlows)
        Write-Host 'Database imported.' -ForegroundColor Green

        # Create a dedicated application account instead of running the web app as MySQL root.
        # The generated hexadecimal password is safe to embed in this local PHP config file.
        $appDbPassword = [Guid]::NewGuid().ToString('N') + [Guid]::NewGuid().ToString('N')
        $appUserSql = @"
CREATE USER IF NOT EXISTS 'oppora_app'@'127.0.0.1' IDENTIFIED BY '$appDbPassword';
ALTER USER 'oppora_app'@'127.0.0.1' IDENTIFIED BY '$appDbPassword';
GRANT ALL PRIVILEGES ON oppora.* TO 'oppora_app'@'127.0.0.1';
FLUSH PRIVILEGES;
"@
        Invoke-MySql $appUserSql
        $localConfigPath = Join-Path $ProjectRoot 'app\config.local.php'
        $localConfigContent = "<?php`r`nreturn [`r`n    'db_user' => 'oppora_app',`r`n    'db_pass' => '$appDbPassword',`r`n];`r`n"
        [IO.File]::WriteAllText($localConfigPath, $localConfigContent, [Text.UTF8Encoding]::new($false))
        Write-Host 'Created a dedicated Oppora database account.' -ForegroundColor Green
    }
    finally {
        Remove-Item Env:\MYSQL_PWD -ErrorAction SilentlyContinue
    }

    Write-Host ''
    Write-Host 'Create the first Oppora administrator account.' -ForegroundColor Cyan
    $adminEmail = Read-Host 'Administrator email'
    $adminSecure = Read-Host 'Administrator password (minimum 12 characters)' -AsSecureString
    $adminPassword = Convert-SecureStringToPlainText $adminSecure
    if ($adminPassword.Length -lt 12) { throw 'Administrator password must contain at least 12 characters. Run setup again to create the account.' }

    try {
        $env:OPPORA_ADMIN_EMAIL = $adminEmail
        $env:OPPORA_ADMIN_PASSWORD = $adminPassword
        & $phpExe (Join-Path $ProjectRoot 'scripts\create_admin.php')
        if ($LASTEXITCODE -ne 0) { throw 'Administrator account creation failed.' }
    }
    finally {
        Remove-Item Env:\OPPORA_ADMIN_EMAIL -ErrorAction SilentlyContinue
        Remove-Item Env:\OPPORA_ADMIN_PASSWORD -ErrorAction SilentlyContinue
        $adminPassword = $null
        $adminSecure = $null
        $appDbPassword = $null
    }

    Write-Host ''
    Write-Host 'Running PHP smoke tests...'
    & $phpExe (Join-Path $ProjectRoot 'tests\smoke.php')
    if ($LASTEXITCODE -ne 0) { throw 'The PHP smoke tests failed.' }

    Write-Host ''
    Write-Host '==========================================' -ForegroundColor Green
    Write-Host ' OPPORA DATABASE AND ADMIN SETUP COMPLETE' -ForegroundColor Green
    Write-Host '==========================================' -ForegroundColor Green
    if (Test-Path $controlExe) { Start-Process $controlExe }
    Read-Host 'In XAMPP Control Panel, click Start beside Apache. When it is green, press Enter here'
    $relative = $ProjectRoot.Substring($htdocs.Length).TrimStart('\').Replace('\','/')
    $appUrl = 'http://localhost/' + $relative + '/public/'
    Write-Host "Oppora URL: $appUrl" -ForegroundColor Cyan
    $open = Read-Host 'Open the Oppora page in your browser now? (Y/N)'
    if ($open -match '^(Y|YES)$') { Start-Process $appUrl }
    Write-Host 'Sign in with the administrator email and password you just created.'
    Write-Host 'Register a separate student account to test the student journey.'
}
catch {
    Write-Host ''
    Write-Host "SETUP STOPPED: $($_.Exception.Message)" -ForegroundColor Red
    Write-Host 'No success is being claimed. Correct the issue above and run setup_windows.bat again.' -ForegroundColor Yellow
}
finally {
    Remove-Item Env:\MYSQL_PWD -ErrorAction SilentlyContinue
    Remove-Item Env:\OPPORA_ADMIN_EMAIL -ErrorAction SilentlyContinue
    Remove-Item Env:\OPPORA_ADMIN_PASSWORD -ErrorAction SilentlyContinue
}

Write-Host ''
Read-Host 'Press Enter to close this window'
