param(
    [string]$ProjectRoot = "C:/xampp/htdocs/sistema_salas_v3_avancado",
    [string]$BackupDir = "C:/secure_backups/sistema_salas"
)

$ErrorActionPreference = 'Stop'
Set-Location $ProjectRoot

Write-Host "[SEMANAL] Inicio: $(Get-Date -Format s)"

# 1) Executa testes e analise estatica
if (Test-Path "vendor/bin/phpunit") {
    & php vendor/bin/phpunit
    if ($LASTEXITCODE -ne 0) { throw "[SEMANAL] PHPUnit falhou." }
}

if (Test-Path "vendor/bin/phpstan") {
    & php vendor/bin/phpstan analyse --memory-limit=512M
    if ($LASTEXITCODE -ne 0) { throw "[SEMANAL] PHPStan falhou." }
}

# 2) Seleciona backup mais recente e testa restore
$lastBackup = Get-ChildItem -Path $BackupDir -File |
    Where-Object { $_.Extension -in '.sql', '.enc' } |
    Sort-Object LastWriteTime -Descending |
    Select-Object -First 1

if (-not $lastBackup) {
    throw "[SEMANAL] Nenhum backup encontrado em $BackupDir"
}

& powershell -ExecutionPolicy Bypass -File "scripts/test_restore_mysql.ps1" -BackupFile $lastBackup.FullName
if ($LASTEXITCODE -ne 0) {
    throw "[SEMANAL] Teste de restore falhou."
}

Write-Host "[SEMANAL] Restore testado com sucesso: $($lastBackup.FullName)"
Write-Host "[SEMANAL] Fim: $(Get-Date -Format s)"
