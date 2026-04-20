# Checklist de Operacao de Incidente

Use este checklist em incidentes de disponibilidade, degradacao severa ou ataque de abuso.

## 1. Identificacao (0-5 min)
- [ ] Registrar inicio do incidente (data/hora, detector, impacto).
- [ ] Classificar severidade (SEV1/SEV2/SEV3).
- [ ] Nomear comandante do incidente e canal oficial.

## 2. Contencao imediata (5-15 min)
- [ ] Ativar modo de protecao de borda (`Under Attack` ou equivalente).
- [ ] Habilitar/reduzir rate limits de emergencia.
- [ ] Bloquear ASN/paises suspeitos temporariamente.
- [ ] Suspender endpoints nao criticos se necessario.

## 3. Diagnostico rapido (15-30 min)
- [ ] Verificar CPU, memoria, disco e conexoes.
- [ ] Verificar taxa de 5xx e latencia p95.
- [ ] Correlacionar erros de app, Apache e MySQL.
- [ ] Identificar vetor principal (login abuse, API flood, query lenta, etc.).

## 4. Mitigacao orientada (30-60 min)
- [ ] Aplicar regra de bloqueio especifica no WAF.
- [ ] Reduzir timeout e carga concorrente se aplicavel.
- [ ] Forcar lockout/CAPTCHA para abuso de autenticacao.
- [ ] Escalar para rollback se nova versao estiver envolvida.

## 5. Recuperacao e validacao
- [ ] Confirmar retorno dos SLOs (erro/latencia).
- [ ] Desativar medidas temporarias de forma controlada.
- [ ] Confirmar integridade funcional (login, reservas, chamados, calendario).

## 6. Pos-incidente (ate 24h)
- [ ] Publicar RCA inicial com linha do tempo.
- [ ] Criar acoes corretivas com donos e prazos.
- [ ] Atualizar runbook e thresholds se necessario.
