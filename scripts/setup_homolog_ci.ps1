param(
    [string]$ProjectRoot = (Resolve-Path (Join-Path $PSScriptRoot '..')).Path,
    [string]$PhpPath = 'C:/xampp/php/php.exe',
    [string]$ComposerPhar = 'composer.phar',

    [string]$EnvExamplePath = '.env.example',
    [string]$EnvPath = '.env',

    [string]$DbHost = $env:DB_HOST,
    [string]$DbPort = $env:DB_PORT,
    [string]$DbName = $env:DB_NAME,
    [string]$DbUser = $env:DB_USER,
    [string]$DbPass = $env:DB_PASS,
    [string]$MysqlBin = $env:MYSQL_BIN,
    [string]$BackupDir = './backups',

    [string[]]$MigrationFiles = @(
        'database/upgrade_security.sql',
        'database/upgrade_chamado_categorias.sql',
        'database/upgrade_inventario.sql'
    ),

    [switch]$SkipComposerInstall,
    [switch]$SkipBackup,
    [switch]$SkipMigrations,
    [switch]$SkipTests,
    [switch]$SkipPhpStan,
    [switch]$SkipEnvEnsure
)

$ErrorActionPreference = 'Stop'
Set-StrictMode -Version Latest

function Assert-FileExists {
    param([string]$Path, [string]$Message)
    if (-not (Test-Path $Path)) {
        throw $Message
    }
}

function Get-PassArg {
    param([string]$DbPass)
    if ([string]::IsNullOrWhiteSpace($DbPass)) { return '' }
    return "--password=$DbPass"
}

Set-Location $ProjectRoot

if (-not (Test-Path $PhpPath)) {
    throw "PHP nao encontrado em $PhpPath"
}

if ([string]::IsNullOrWhiteSpace($DbHost)) { $DbHost = 'localhost' }
if ([string]::IsNullOrWhiteSpace($DbPort)) { $DbPort = '3306' }
if ([string]::IsNullOrWhiteSpace($MysqlBin)) { $MysqlBin = 'C:/xampp/mysql/bin' }

$Mysql = Join-Path $MysqlBin 'mysql.exe'
$Mysqldump = Join-Path $MysqlBin 'mysqldump.exe'

if (-not $SkipEnvEnsure) {
    if (-not (Test-Path $EnvPath)) {
        Assert-FileExists -Path $EnvExamplePath -Message "Arquivo $EnvExamplePath nao encontrado para criar $EnvPath"
        Copy-Item $EnvExamplePath $EnvPath
        Write-Host "[OK] Criado $EnvPath a partir de $EnvExamplePath"
    } else {
        Write-Host "[OK] Arquivo $EnvPath ja existe"
    }
}

if (-not $SkipComposerInstall) {
    if (-not (Test-Path $ComposerPhar)) {
        Write-Host '[INFO] Baixando Composer local (composer.phar)...'
        Invoke-WebRequest -Uri 'https://getcomposer.org/installer' -OutFile 'composer-setup.php'
        & $PhpPath 'composer-setup.php' --install-dir='.' --filename='composer.phar'
        Remove-Item 'composer-setup.php' -Force
    }

    Assert-FileExists -Path $ComposerPhar -Message "composer.phar nao encontrado"

    Write-Host '[INFO] Instalando dependencias Composer...'
    & $PhpPath $ComposerPhar install --no-interaction --prefer-dist
    if ($LASTEXITCODE -ne 0) {
        throw 'Falha no composer install'
    }
    Write-Host '[OK] Dependencias instaladas'
}

if (-not $SkipBackup) {
    if ([string]::IsNullOrWhiteSpace($DbName) -or [string]::IsNullOrWhiteSpace($DbUser)) {
        throw 'Para backup, defina DB_NAME e DB_USER via parametros ou variaveis de ambiente'
    }

    Assert-FileExists -Path $Mysqldump -Message "mysqldump.exe nao encontrado em $Mysqldump"

    if (-not (Test-Path $BackupDir)) {
        New-Item -Path $BackupDir -ItemType Directory | Out-Null
    }

    $Timestamp = Get-Date -Format 'yyyyMMdd_HHmmss'
    $BackupFile = Join-Path $BackupDir ("{0}_pre_migrations_{1}.sql" -f $DbName, $Timestamp)
    $PassArg = Get-PassArg -DbPass $DbPass

    Write-Host "[INFO] Gerando backup em $BackupFile"
    & $Mysqldump --host=$DbHost --port=$DbPort --user=$DbUser $PassArg --single-transaction --routines --events $DbName > $BackupFile
    if ($LASTEXITCODE -ne 0) {
        throw 'Falha no backup do banco'
    }
    Write-Host '[OK] Backup concluido'
}

if (-not $SkipMigrations) {
    if ([string]::IsNullOrWhiteSpace($DbName) -or [string]::IsNullOrWhiteSpace($DbUser)) {
        throw 'Para migracoes, defina DB_NAME e DB_USER via parametros ou variaveis de ambiente'
    }

    Assert-FileExists -Path $Mysql -Message "mysql.exe nao encontrado em $Mysql"

    $SourceParts = @()
    foreach ($RelativeFile in $MigrationFiles) {
        $AbsolutePath = (Resolve-Path (Join-Path $ProjectRoot $RelativeFile)).Path
        if (-not (Test-Path $AbsolutePath)) {
            throw "Arquivo de migracao nao encontrado: $RelativeFile"
        }
        $SqlPath = $AbsolutePath.Replace('\\', '/')
        $SourceParts += "source $SqlPath"
    }

    $SqlCmd = ($SourceParts -join '; ') + ';'
    $PassArg = Get-PassArg -DbPass $DbPass

    Write-Host '[INFO] Aplicando migracoes SQL...'
    & $Mysql --host=$DbHost --port=$DbPort --user=$DbUser $PassArg $DbName -e $SqlCmd
    if ($LASTEXITCODE -ne 0) {
        throw 'Falha ao aplicar migracoes'
    }
    Write-Host '[OK] Migracoes aplicadas'
}

if (-not $SkipTests) {
    Assert-FileExists -Path (Join-Path $ProjectRoot 'vendor/bin/phpunit.bat') -Message 'phpunit.bat nao encontrado. Rode composer install primeiro.'

    Write-Host '[INFO] Executando testes PHPUnit...'
    & (Join-Path $ProjectRoot 'vendor/bin/phpunit.bat')
    if ($LASTEXITCODE -ne 0) {
        throw 'Falha nos testes PHPUnit'
    }
    Write-Host '[OK] Testes concluidos'
}

if (-not $SkipPhpStan) {
    Assert-FileExists -Path (Join-Path $ProjectRoot 'vendor/bin/phpstan.bat') -Message 'phpstan.bat nao encontrado. Rode composer install primeiro.'

    Write-Host '[INFO] Executando PHPStan...'
    & (Join-Path $ProjectRoot 'vendor/bin/phpstan.bat') analyse --memory-limit=512M
    if ($LASTEXITCODE -ne 0) {
        throw 'Falha no PHPStan'
    }
    Write-Host '[OK] PHPStan concluido'
}

Write-Host '[DONE] Fluxo nao interativo finalizado com sucesso.'
