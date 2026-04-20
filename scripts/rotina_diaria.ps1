param(
    [string]$ProjectRoot = "C:/xampp/htdocs/sistema_salas_v3_avancado",
    [string]$BackupScript = "scripts/backup_mysql.ps1"
)

$ErrorActionPreference = 'Stop'
Set-Location $ProjectRoot

Write-Host "[DIARIO] Inicio: $(Get-Date -Format s)"

# 1) Verifica disponibilidade local
try {
    $health = Invoke-WebRequest -Uri "http://localhost/sistema_salas_v3_avancado/" -UseBasicParsing -TimeoutSec 10
    Write-Host "[DIARIO] HTTP status: $($health.StatusCode)"
} catch {
    Write-Host "[DIARIO] FALHA de disponibilidade local: $($_.Exception.Message)"
}

# 2) Executa backup diario (com criptografia se BACKUP_ENCRYPT_PASSWORD estiver definida)
& powershell -ExecutionPolicy Bypass -File $BackupScript
if ($LASTEXITCODE -ne 0) {
    throw "[DIARIO] Backup falhou."
}

# 3) Exibe uso de CPU/memoria para verificacao rapida
$os = Get-CimInstance Win32_OperatingSystem
$cpu = Get-Counter '\Processor(_Total)\% Processor Time' -SampleInterval 1 -MaxSamples 3 |
    Select-Object -ExpandProperty CounterSamples |
    Measure-Object -Property CookedValue -Average |
    Select-Object -ExpandProperty Average
$usedMemPct = [math]::Round((($os.TotalVisibleMemorySize - $os.FreePhysicalMemory) / $os.TotalVisibleMemorySize) * 100, 2)

Write-Host "[DIARIO] CPU media: $([math]::Round($cpu,2))%"
Write-Host "[DIARIO] Memoria usada: $usedMemPct%"
Write-Host "[DIARIO] Fim: $(Get-Date -Format s)"
