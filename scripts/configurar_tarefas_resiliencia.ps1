param(
    [string]$ProjectRoot = "C:/xampp/htdocs/sistema_salas_v3_avancado"
)

$ErrorActionPreference = 'Stop'

$dailyCmd = "powershell -ExecutionPolicy Bypass -File $ProjectRoot/scripts/rotina_diaria.ps1"
$weeklyCmd = "powershell -ExecutionPolicy Bypass -File $ProjectRoot/scripts/rotina_semanal.ps1"

schtasks /Create /SC DAILY /TN "SistemaSalasRotinaDiaria" /TR $dailyCmd /ST 02:00 /F
schtasks /Create /SC WEEKLY /D SUN /TN "SistemaSalasRotinaSemanal" /TR $weeklyCmd /ST 03:00 /F

Write-Host "Tarefas agendadas com sucesso."
Write-Host "- SistemaSalasRotinaDiaria (02:00 diariamente)"
Write-Host "- SistemaSalasRotinaSemanal (domingo 03:00)"
