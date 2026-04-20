param(
    [string]$DbName = $env:DB_NAME,
    [string]$DbUser = $env:DB_USER,
    [string]$DbPass = $env:DB_PASS,
    [string]$DbHost = $env:DB_HOST,
    [string]$DbPort = $env:DB_PORT,
    [string]$MysqlBin = $env:MYSQL_BIN,
    [string]$BackupDir = $env:BACKUP_DIR,
    [string]$EncryptPassword = $env:BACKUP_ENCRYPT_PASSWORD,
    [switch]$KeepPlainSql
)

if ([string]::IsNullOrWhiteSpace($DbName)) { $DbName = 'sistema_salas' }
if ([string]::IsNullOrWhiteSpace($DbUser)) { $DbUser = 'root' }
if ([string]::IsNullOrWhiteSpace($DbHost)) { $DbHost = 'localhost' }
if ([string]::IsNullOrWhiteSpace($DbPort)) { $DbPort = '3306' }
if ([string]::IsNullOrWhiteSpace($MysqlBin)) { $MysqlBin = 'C:/xampp/mysql/bin' }
if ([string]::IsNullOrWhiteSpace($BackupDir)) { $BackupDir = 'C:/secure_backups/sistema_salas' }

function Protect-FileAes {
    param(
        [Parameter(Mandatory=$true)][string]$InputFile,
        [Parameter(Mandatory=$true)][string]$Password
    )

    if (-not (Test-Path $InputFile)) {
        throw "Arquivo para criptografia nao encontrado: $InputFile"
    }

    $salt = New-Object byte[] 16
    [System.Security.Cryptography.RandomNumberGenerator]::Create().GetBytes($salt)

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
    $aes.GenerateIV()

    $outputFile = "$InputFile.enc"
    $inputBytes = [System.IO.File]::ReadAllBytes($InputFile)
    $encryptor = $aes.CreateEncryptor()
    $cipherBytes = $encryptor.TransformFinalBlock($inputBytes, 0, $inputBytes.Length)

    $header = [System.Text.Encoding]::ASCII.GetBytes('SSV3AES1')
    $allBytes = New-Object System.Collections.Generic.List[byte]
    $allBytes.AddRange($header)
    $allBytes.AddRange($salt)
    $allBytes.AddRange($aes.IV)
    $allBytes.AddRange($cipherBytes)
    [System.IO.File]::WriteAllBytes($outputFile, $allBytes.ToArray())

    return $outputFile
}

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

if (-not [string]::IsNullOrWhiteSpace($EncryptPassword)) {
    $encryptedFile = Protect-FileAes -InputFile $dumpFile -Password $EncryptPassword
    if (-not $KeepPlainSql) {
        Remove-Item -Path $dumpFile -Force
        Write-Host "Backup criptografado criado com sucesso: $encryptedFile"
    } else {
        Write-Host "Backup criado com sucesso: $dumpFile"
        Write-Host "Backup criptografado criado com sucesso: $encryptedFile"
    }
} else {
    Write-Host "Backup criado com sucesso: $dumpFile"
}
