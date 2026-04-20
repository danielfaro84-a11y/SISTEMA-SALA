param(
    [Parameter(Mandatory=$true)]
    [string]$BackupFile,
    [string]$TargetDb = 'sistema_salas_restore_test',
    [string]$DbUser = $env:DB_USER,
    [string]$DbPass = $env:DB_PASS,
    [string]$DbHost = $env:DB_HOST,
    [string]$DbPort = $env:DB_PORT,
    [string]$MysqlBin = $env:MYSQL_BIN,
    [string]$DecryptPassword = $env:BACKUP_ENCRYPT_PASSWORD
)

if ([string]::IsNullOrWhiteSpace($DbUser)) { $DbUser = 'root' }
if ([string]::IsNullOrWhiteSpace($DbHost)) { $DbHost = 'localhost' }
if ([string]::IsNullOrWhiteSpace($DbPort)) { $DbPort = '3306' }
if ([string]::IsNullOrWhiteSpace($MysqlBin)) { $MysqlBin = 'C:/xampp/mysql/bin' }

function Unprotect-FileAes {
    param(
        [Parameter(Mandatory=$true)][string]$InputFile,
        [Parameter(Mandatory=$true)][string]$Password,
        [Parameter(Mandatory=$true)][string]$OutputFile
    )

    $allBytes = [System.IO.File]::ReadAllBytes($InputFile)
    if ($allBytes.Length -lt 40) {
        throw 'Arquivo criptografado invalido (tamanho insuficiente).'
    }

    $header = [System.Text.Encoding]::ASCII.GetString($allBytes, 0, 8)
    if ($header -ne 'SSV3AES1') {
        throw 'Cabecalho de criptografia invalido.'
    }

    $salt = $allBytes[8..23]
    $iv = $allBytes[24..39]
    $cipherBytes = $allBytes[40..($allBytes.Length - 1)]

    $pbkdf2 = New-Object System.Security.Cryptography.Rfc2898DeriveBytes(
        $Password,
        $salt,
        150000,
        [System.Security.Cryptography.HashAlgorithmName]::SHA256
    )

    $aes = [System.Security.Cryptography.Aes]::Create()
    $aes.KeySize = 256
    $aes.Mode = [System.Security.Cryptography.CipherMode]::CBC
    $aes.Padding = [System.Security.Cryptography.PaddingMode]::PKCS7
    $aes.Key = $pbkdf2.GetBytes(32)
    $aes.IV = $iv

    $decryptor = $aes.CreateDecryptor()
    $plainBytes = $decryptor.TransformFinalBlock($cipherBytes, 0, $cipherBytes.Length)
    [System.IO.File]::WriteAllBytes($OutputFile, $plainBytes)
}

if (-not (Test-Path $BackupFile)) {
    throw "Arquivo de backup não encontrado: $BackupFile"
}

$mysql = Join-Path $MysqlBin 'mysql.exe'
if (-not (Test-Path $mysql)) {
    throw "mysql.exe não encontrado em $mysql"
}

$passArg = if ([string]::IsNullOrEmpty($DbPass)) { '' } else { "--password=$DbPass" }
$backupToRestore = $BackupFile
$tempFile = $null

if ($BackupFile.ToLowerInvariant().EndsWith('.enc')) {
    if ([string]::IsNullOrWhiteSpace($DecryptPassword)) {
        throw 'Backup .enc detectado, mas BACKUP_ENCRYPT_PASSWORD nao foi informado.'
    }

    $tempFile = Join-Path ([System.IO.Path]::GetTempPath()) ("restore_" + [Guid]::NewGuid().ToString() + ".sql")
    Unprotect-FileAes -InputFile $BackupFile -Password $DecryptPassword -OutputFile $tempFile
    $backupToRestore = $tempFile
}

& $mysql --host=$DbHost --port=$DbPort --user=$DbUser $passArg -e "DROP DATABASE IF EXISTS $TargetDb; CREATE DATABASE $TargetDb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if ($LASTEXITCODE -ne 0) {
    throw 'Falha ao criar banco de teste para restore.'
}

Get-Content $backupToRestore | & $mysql --host=$DbHost --port=$DbPort --user=$DbUser $passArg $TargetDb
if ($LASTEXITCODE -ne 0) {
    throw 'Falha ao restaurar backup no banco de teste.'
}

& $mysql --host=$DbHost --port=$DbPort --user=$DbUser $passArg -D $TargetDb -e "SHOW TABLES;"
if ($LASTEXITCODE -ne 0) {
    throw 'Restore realizado, porém verificação de tabelas falhou.'
}

if ($tempFile -and (Test-Path $tempFile)) {
    Remove-Item -Path $tempFile -Force
}

Write-Host "Restore de teste concluído com sucesso no banco: $TargetDb"
