# Plano de Resiliencia em 7 Dias

Este plano transforma os requisitos de anti-queda em execucao operacional real para o sistema.

## Dia 1 - Blindagem de borda (trafego)
- Ativar Cloudflare (ou WAF equivalente) em frente ao dominio.
- Regras de rate limit:
  - `/login`: 10 req/min por IP.
  - `/api/*`: 60 req/min por IP.
- Bloquear paises/ASNs nao necessarios para operacao.
- Definir playbook de emergencia para `Under Attack Mode`.

Checklist rapido:
- [ ] WAF ativo no DNS/proxy.
- [ ] Regra `/login` publicada e testada.
- [ ] Regra `/api/*` publicada e testada.
- [ ] Lista de paises/ASN revisada com negocio.
- [ ] Procedimento de ativacao emergencial validado.

## Dia 2 - Hardening Apache/PHP no XAMPP
- php.ini (producao):
  - `memory_limit=256M`
  - `max_execution_time=30`
  - `post_max_size=12M`
  - `upload_max_filesize=10M`
  - `display_errors=Off`
  - `log_errors=On`
- httpd.conf:
  - `Timeout 30`
  - `KeepAlive On`
  - `MaxKeepAliveRequests 100`
  - `KeepAliveTimeout 3`
- Ativar `mod_evasive`/`mod_security` se disponivel.
- Revisar ACL/permissoes para remover escrita ampla.

Checklist rapido:
- [ ] php.ini aplicado e Apache reiniciado.
- [ ] timeout/keepalive ajustados.
- [ ] mod_security e/ou mod_evasive ativos (ou plano alternativo de WAF).
- [ ] Pastas sensiveis com permissao minima necessaria.

## Dia 3 - Protecao de autenticacao e abuso
- Lockout progressivo por IP e usuario (janela movel).
- Log estruturado de tentativas de login.
- CAPTCHA apos N falhas consecutivas (ex.: 5).
- Politica de senha forte para todos os perfis.
- MFA para contas admin (via IdP/proxy quando possivel).

Checklist rapido:
- [ ] Limite e janela de lockout definidos.
- [ ] Telemetria de falhas de login ativa.
- [ ] CAPTCHA habilitado em falhas repetidas.
- [ ] Politica de senha forte aplicada.
- [ ] MFA admin habilitado ou backlog formal com prazo.

## Dia 4 - Banco de dados resiliente
- Ativar slow query log no MySQL.
- Revisar queries lentas de calendario/reservas/chamados.
- Ajustar `max_connections`, `wait_timeout`, `connect_timeout`.
- Validar charset/collation (`utf8mb4`) e crescimento de tabelas criticas.

Checklist rapido:
- [ ] Slow query log ativo.
- [ ] Top queries lentas analisadas.
- [ ] Indices faltantes mapeados e aplicados.
- [ ] Parametros de conexao/timeout revisados.

## Dia 5 - Observabilidade e alertas
- Centralizar logs de app, Apache e MySQL.
- Alertas minimos:
  - CPU > 80% por 5 min.
  - Memoria > 85% por 5 min.
  - 5xx acima de baseline.
  - Pico de login falho.
- Painel minimo: uptime, latencia p95, erro %, throughput.

Checklist rapido:
- [ ] Coleta central de logs ativa.
- [ ] Alertas configurados e testados.
- [ ] Dashboard publicado para equipe.

## Dia 6 - Continuidade e recuperacao
- Backup diario fora do webroot e, idealmente, fora do host.
- Backup criptografado em repouso.
- Restore de teste semanal com checklist.
- Definir RTO/RPO e rollback.

Checklist rapido:
- [ ] Backup diario automatizado.
- [ ] Criptografia de backup ativa.
- [ ] Restore semanal comprovado.
- [ ] RTO/RPO aprovados.

## Dia 7 - Simulado de incidente e Go/No-Go
- Teste de carga controlado (k6/JMeter) em homologacao.
- Simular playbook:
  - ativar protecao de borda
  - reduzir superficie de ataque
  - executar rollback rapido
- Publicar runbook operacional final.

Checklist rapido:
- [ ] Simulado executado sem indisponibilizar producao.
- [ ] Responsaveis/contatos atualizados.
- [ ] Go/No-Go registrado e aprovado.

## Checklist tecnico minimo de resiliencia
- [ ] Rate limit ativo em `/login` e `/api/*`.
- [ ] Backup diario com restore semanal testado.
- [ ] Alertas de recurso e erro funcionando.
- [ ] CI obrigatoria antes de merge.
- [ ] Plano de resposta com donos e contatos.
