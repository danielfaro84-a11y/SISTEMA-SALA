# Operacao de Backup e Restore

## 1. Gerar backup manual
```powershell
Set-Location c:\xampp\htdocs\sistema_salas_v3_avancado
Set-Item Env:BACKUP_ENCRYPT_PASSWORD "troque-por-um-segredo-forte"
.\scripts\backup_mysql.ps1
```

Padrao atual:
- Backup salvo em `C:/secure_backups/sistema_salas` (fora do webroot)
- Se `BACKUP_ENCRYPT_PASSWORD` estiver definida, o backup vira `.enc`

## 2. Testar restore manual
```powershell
Set-Location c:\xampp\htdocs\sistema_salas_v3_avancado
.\scripts\test_restore_mysql.ps1 -BackupFile C:\secure_backups\sistema_salas\sistema_salas_YYYYMMDD_HHMMSS.sql.enc
```

## 3. Agendar backup diario no Windows (02:00)
```powershell
Set-Location c:\xampp\htdocs\sistema_salas_v3_avancado
.\scripts\configurar_tarefas_resiliencia.ps1
```

## 4. Agendar teste de restore semanal (domingo 03:00)
Ja coberto por `configurar_tarefas_resiliencia.ps1`, que cria:
- `SistemaSalasRotinaDiaria` (02:00)
- `SistemaSalasRotinaSemanal` (domingo 03:00)

## 5. Recomendacoes
- Mantenha backups fora do servidor principal.
- Criptografe backups em repouso.
- Monitore falhas de tarefa agendada.
- Defina politica de retencao (ex.: 30 dias).
- Valide semanalmente o restore automatico.
