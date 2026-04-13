# Operacao de Backup e Restore

## 1. Gerar backup manual
```powershell
Set-Location c:\xampp\htdocs\sistema_salas_v3_avancado
.\scripts\backup_mysql.ps1
```

## 2. Testar restore manual
```powershell
Set-Location c:\xampp\htdocs\sistema_salas_v3_avancado
.\scripts\test_restore_mysql.ps1 -BackupFile .\backups\sistema_salas_YYYYMMDD_HHMMSS.sql
```

## 3. Agendar backup diario no Windows (02:00)
```powershell
schtasks /Create /SC DAILY /TN "SistemaSalasBackup" /TR "powershell -ExecutionPolicy Bypass -File c:\xampp\htdocs\sistema_salas_v3_avancado\scripts\backup_mysql.ps1" /ST 02:00
```

## 4. Agendar teste de restore semanal (domingo 03:00)
```powershell
schtasks /Create /SC WEEKLY /D SUN /TN "SistemaSalasRestoreTest" /TR "powershell -ExecutionPolicy Bypass -File c:\xampp\htdocs\sistema_salas_v3_avancado\scripts\test_restore_mysql.ps1 -BackupFile c:\caminho\ultimo_backup.sql" /ST 03:00
```

## 5. Recomendacoes
- Mantenha backups fora do servidor principal.
- Criptografe backups em repouso.
- Monitore falhas de tarefa agendada.
- Defina politica de retencao (ex.: 30 dias).
