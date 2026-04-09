# Perfis de Acesso do Sistema

Este documento define, de forma objetiva, o que cada perfil pode fazer no sistema de salas.

## Resumo por perfil

### `admin`

Perfil de gestão total do sistema.

Pode:
- acessar dashboard, salas, equipamentos, chamados, calendário, TV e reservas;
- criar, editar e remover salas;
- criar, editar e remover equipamentos;
- criar, editar e remover usuários;
- abrir chamados e também atualizar status/comentários dos chamados;
- solicitar reserva;
- editar ou cancelar qualquer reserva;
- acessar o painel de manutenção;
- aprovar ou rejeitar reservas pendentes.

### `manutencao`

Perfil técnico-operacional.

Pode:
- acessar dashboard, salas, equipamentos, chamados, calendário, TV e reservas;
- abrir chamados;
- solicitar reserva;
- editar ou cancelar apenas as próprias reservas;
- acessar o painel de manutenção;
- aprovar ou rejeitar reservas pendentes.

Não pode:
- criar, editar ou remover salas;
- criar, editar ou remover equipamentos;
- gerenciar usuários;
- atualizar status/comentários de chamados pelo fluxo atual.

### `recepcao`

Perfil de operação administrativa de apoio.

Pode:
- acessar dashboard, salas, equipamentos, chamados, calendário, TV e reservas;
- abrir chamados;
- solicitar reserva;
- editar ou cancelar apenas as próprias reservas;
- aprovar ou rejeitar reservas pendentes.

Não pode:
- acessar o painel de manutenção;
- criar, editar ou remover salas;
- criar, editar ou remover equipamentos;
- gerenciar usuários;
- atualizar status/comentários de chamados.

### `professor`

Perfil solicitante.

Pode:
- acessar dashboard, salas, equipamentos, chamados, calendário, TV e reservas;
- abrir chamados;
- solicitar reserva;
- editar ou cancelar apenas as próprias reservas.

Não pode:
- aprovar ou rejeitar reservas;
- acessar o painel de manutenção;
- criar, editar ou remover salas;
- criar, editar ou remover equipamentos;
- gerenciar usuários;
- atualizar status/comentários de chamados.

## Matriz de permissões

| Funcionalidade | Admin | Manutenção | Recepção | Professor |
|---|---|---|---|---|
| Acessar dashboard, salas, equipamentos, chamados, calendário e TV | Sim | Sim | Sim | Sim |
| Solicitar reserva de sala | Sim | Sim | Sim | Sim |
| Editar/cancelar a própria reserva | Sim | Sim | Sim | Sim |
| Editar/cancelar reserva de qualquer usuário | Sim | Não | Não | Não |
| Abrir chamado | Sim | Sim | Sim | Sim |
| Atualizar status/comentário de chamado | Sim | Não | Não | Não |
| Acessar painel de manutenção | Sim | Sim | Não | Não |
| Aprovar/rejeitar reservas pendentes | Sim | Sim | Sim | Não |
| Criar sala | Sim | Não | Não | Não |
| Editar/deletar salas | Sim | Não | Não | Não |
| Criar/editar/deletar equipamentos | Sim | Não | Não | Não |
| Gerenciar usuários | Sim | Não | Não | Não |

## Regras de interpretação

- `admin` e `administrador` são tratados como o mesmo perfil.
- `manutencao` e `manutenção` são tratados como o mesmo perfil.
- `recepcao` e `recepção` são tratados como o mesmo perfil.
- `usuario` é um perfil genérico e hoje deve ser tratado com os mesmos poderes de `professor`.
- O painel de manutenção é de consulta técnica; no fluxo atual, a atualização de chamados continua restrita a `admin`.
- A aprovação de reservas é permitida para `admin`, `manutencao` e `recepcao`.

## Níveis aceitos no campo `usuarios.nivel`

- `admin`
- `administrador`
- `manutencao`
- `manutenção`
- `recepcao`
- `recepção`
- `professor`
- `usuario`
