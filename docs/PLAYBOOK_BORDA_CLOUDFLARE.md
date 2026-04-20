# Playbook de Borda - Cloudflare

Este playbook cobre ativacao de WAF/rate limit e resposta rapida em incidente.

## Baseline obrigatoria
- Proxy Cloudflare ativo para o dominio.
- TLS mode Full (strict), HTTPS Always On.
- WAF Managed Rules habilitado.

## Rate limit recomendado
- Regra 1: `/login`
  - Condicao: path equals `/login`
  - Limite: 10 req/min por IP
  - Acao: Managed Challenge ou Block por 10 min
- Regra 2: `/api/*`
  - Condicao: path starts with `/api/`
  - Limite: 60 req/min por IP
  - Acao: Managed Challenge; em abuso persistente usar Block

## Geoblocking / ASN blocking
- Permitir apenas paises necessarios ao negocio.
- Bloquear ASN de origem recorrente de abuso.
- Revisar whitelist para equipe remota antes de publicar.

## Emergencia - Under Attack
Quando ativar:
- erro 5xx acima de baseline por 5 min com trafego anomalo
- pico de login falho ou flood API acima de 3x baseline

Passos:
1. Habilitar Under Attack.
2. Reforcar limites de rate limit temporariamente.
3. Bloquear ASN/paises suspeitos.
4. Acompanhar queda de erro 5xx e latencia.
5. Desativar gradualmente apos estabilizacao.

## Validacao apos mudancas
- Testar acesso legitimo de usuario comum.
- Confirmar login e chamadas API essenciais.
- Registrar alteracao em changelog operacional.
