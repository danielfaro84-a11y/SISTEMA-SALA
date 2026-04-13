param(
    [string]$DbName = $env:DB_NAME,
    [string]$DbUser = $env:DB_USER,
    [string]$DbPass = $env:DB_PASS,
    [string]$DbHost = $env:DB_HOST,
    [string]$DbPort = $env:DB_PORT,
    [string]$MysqlBin = $env:MYSQL_BIN,
    [string]$BackupDir = $env:BACKUP_DIR
)

if ([string]::IsNullOrWhiteSpace($DbName)) { $DbName = 'sistema_salas' }
if ([string]::IsNullOrWhiteSpace($DbUser)) { $DbUser = 'root' }
if ([string]::IsNullOrWhiteSpace($DbHost)) { $DbHost = 'localhost' }
if ([string]::IsNullOrWhiteSpace($DbPort)) { $DbPort = '3306' }
if ([string]::IsNullOrWhiteSpace($MysqlBin)) { $MysqlBin = 'C:/xampp/mysql/bin' }
if ([string]::IsNullOrWhiteSpace($BackupDir)) { $BackupDir = './backups' }

$timestamp = Get-Date -Format 'yyyyMMdd_HHmmss'
if (-not (Test-Path $BackupDir)) {
    New-Item -Path $BackupDir -ItemType Directory | Out-Null
}

$dumpFile = Join-Path $BackupDir "${DbName}_${timestamp}.sql"
$mysqldump = Join-Path $MysqlBin 'mysqldump.exe'

if (-not (Test-Path $mysqldump)) {
    throw "mysqldump não encontrado em $mysqldump"
}

$passArg = if ([string]::IsNullOrEmpty($DbPass)) { '' } else { "--password=$DbPass" }

& $mysqldump --host=$DbHost --port=$DbPort --user=$DbUser $passArg --single-transaction --routines --events $DbName > $dumpFile

if ($LASTEXITCODE -ne 0) {
    throw 'Falha ao gerar backup do banco.'
}

Write-Host "Backup criado com sucesso: $dumpFile"
