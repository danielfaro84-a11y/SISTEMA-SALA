# Checklist de Producao - Sistema de Salas

## 1. Seguranca
- [ ] `APP_ENV=production` e `FORCE_HTTPS=true` no `.env`
- [ ] Certificado TLS valido e renovacao automatica
- [ ] WAF/Cloudflare ativo com rate limit em `/login` e `/api/*`
- [ ] Usuario de banco sem privilegios de administrador
- [ ] Politica de senha forte ativa
- [ ] Verificar logs de auditoria em `logs/audit.log`
- [ ] Revisar perfis de acesso (admin/manutencao/recepcao/usuario)

## 2. Banco e Backup
- [ ] Backup diario automatizado com `scripts/backup_mysql.ps1`
- [ ] Backup salvo fora do webroot (`C:/secure_backups/sistema_salas`)
- [ ] Criptografia de backup ativa (`BACKUP_ENCRYPT_PASSWORD`)
- [ ] Rotina de retencao de backups (ex.: 30 dias)
- [ ] Teste semanal de restore com `scripts/test_restore_mysql.ps1`
- [ ] Validacao de integridade pos-restore (tabelas e dados-chave)

## 3. Observabilidade
- [ ] Monolog instalado e registrando eventos
- [ ] Sentry configurado (`SENTRY_DSN`) em producao
- [ ] Alarmes para erro 5xx e falhas de login em massa
- [ ] Thresholds aplicados conforme `docs/thresholds_alerta_recomendados.md`

## 4. Qualidade e CI/CD
- [ ] Pipeline CI verde (lint + phpstan + phpunit + cs-fixer)
- [ ] CI obrigatoria antes de merge
- [ ] Deploy via workflow manual apos aprovacao
- [ ] Rollback documentado

## 5. Performance
- [ ] Redis configurado para cache/sessao em producao
- [ ] Limite de recursos e monitoramento de uso

## 6. Compliance Operacional
- [ ] Inventario de credenciais e rotacao de segredos
- [ ] Politica de acesso ao servidor e auditoria de usuarios
- [ ] Documentacao tecnica atualizada
- [ ] Runbook de incidente publicado (`docs/checklist_operacao_incidente.md`)
