# Thresholds Recomendados de Alerta

Estes valores sao base inicial. Ajuste apos 2-4 semanas de baseline real.

## Infraestrutura
- CPU: alerta amarelo > 80% por 5 min; critico > 90% por 5 min.
- Memoria: amarelo > 85% por 5 min; critico > 92% por 5 min.
- Disco livre: amarelo < 20%; critico < 10%.
- Load average (se aplicavel): critico > numero de vCPUs por 10 min.

## Aplicacao HTTP
- Taxa de erro 5xx: amarelo > 2% por 5 min; critico > 5% por 5 min.
- Latencia p95:
  - paginas web: amarelo > 1200ms; critico > 2500ms.
  - API: amarelo > 800ms; critico > 1500ms.
- Throughput anomalo: desvio > 2x do baseline horario.

## Banco de dados
- Conexoes ativas: amarelo > 70% de `max_connections`; critico > 85%.
- Slow queries: amarelo > 20/min; critico > 60/min.
- Replicacao (se houver): lag > 10s amarelo, > 30s critico.

## Seguranca e abuso
- Falhas de login por IP: amarelo > 20 em 5 min; critico > 50 em 5 min.
- Falhas de login por usuario: amarelo > 10 em 15 min; critico > 20 em 15 min.
- Requisicoes bloqueadas por WAF: critico se pico > 3x baseline em 10 min.

## Backups
- Backup diario ausente: critico imediato.
- Falha de restore semanal: critico imediato.
