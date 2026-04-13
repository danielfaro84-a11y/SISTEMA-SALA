param(
    [Parameter(Mandatory=$true)]
    [string]$BackupFile,
    [string]$TargetDb = 'sistema_salas_restore_test',
    [string]$DbUser = $env:DB_USER,
    [string]$DbPass = $env:DB_PASS,
    [string]$DbHost = $env:DB_HOST,
    [string]$DbPort = $env:DB_PORT,
    [string]$MysqlBin = $env:MYSQL_BIN
)

if ([string]::IsNullOrWhiteSpace($DbUser)) { $DbUser = 'root' }
if ([string]::IsNullOrWhiteSpace($DbHost)) { $DbHost = 'localhost' }
if ([string]::IsNullOrWhiteSpace($DbPort)) { $DbPort = '3306' }
if ([string]::IsNullOrWhiteSpace($MysqlBin)) { $MysqlBin = 'C:/xampp/mysql/bin' }

if (-not (Test-Path $BackupFile)) {
    throw "Arquivo de backup não encontrado: $BackupFile"
}

$mysql = Join-Path $MysqlBin 'mysql.exe'
if (-not (Test-Path $mysql)) {
    throw "mysql.exe não encontrado em $mysql"
}

$passArg = if ([string]::IsNullOrEmpty($DbPass)) { '' } else { "--password=$DbPass" }

& $mysql --host=$DbHost --port=$DbPort --user=$DbUser $passArg -e "DROP DATABASE IF EXISTS $TargetDb; CREATE DATABASE $TargetDb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if ($LASTEXITCODE -ne 0) {
    throw 'Falha ao criar banco de teste para restore.'
}

Get-Content $BackupFile | & $mysql --host=$DbHost --port=$DbPort --user=$DbUser $passArg $TargetDb
if ($LASTEXITCODE -ne 0) {
    throw 'Falha ao restaurar backup no banco de teste.'
}

& $mysql --host=$DbHost --port=$DbPort --user=$DbUser $passArg -D $TargetDb -e "SHOW TABLES;"
if ($LASTEXITCODE -ne 0) {
    throw 'Restore realizado, porém verificação de tabelas falhou.'
}

Write-Host "Restore de teste concluído com sucesso no banco: $TargetDb"
