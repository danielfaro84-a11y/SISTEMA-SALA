<?php
/**
 * Constantes do sistema para evitar valores mágicos
 */

// Status de reservas
const RESERVA_STATUS_ABERTO = 'Aberto';
const RESERVA_STATUS_PENDENTE = 'Pendente';
const RESERVA_STATUS_CANCELADO = 'Cancelado';

// Status de salas
const SALA_STATUS_DISPONIVEL = 'Disponivel';
const SALA_STATUS_MANUTENCAO = 'Manutencao';
const SALA_STATUS_INDISPONIVEL = 'Indisponivel';

// Status de equipamentos
const EQUIPAMENTO_STATUS_FUNCIONANDO = 'Funcionando';
const EQUIPAMENTO_STATUS_COM_DEFEITO = 'Com Defeito';
const EQUIPAMENTO_STATUS_EM_MANUTENCAO = 'Em Manutenção';

// Status de chamados
const CHAMADO_STATUS_ABERTO = 'Aberto';
const CHAMADO_STATUS_RESOLVIDO = 'Resolvido';
const CHAMADO_STATUS_EM_ANDAMENTO = 'Em Andamento';

// Status de usuários
const USUARIO_STATUS_ATIVO = 'Ativo';
const USUARIO_STATUS_INATIVO = 'Inativo';

// Níveis de usuário
const USUARIO_NIVEL_ADMIN = 'admin';
const USUARIO_NIVEL_USUARIO = 'usuario';

// Setores de chamados
const SETOR_TI = 'TI';
const SETOR_MANUTENCAO = 'Manutenção';
const SETOR_LIMPEZA = 'Limpeza';
const SETOR_SEGURANCA = 'Segurança';

// Tipos de equipamento
const EQUIPAMENTO_TIPO_TV = 'TV';
const EQUIPAMENTO_TIPO_AR_CONDICIONADO = 'Ar Condicionado';
const EQUIPAMENTO_TIPO_PROJETOR = 'Projetor';
const EQUIPAMENTO_TIPO_COMPUTADOR = 'Computador';

// Cores para calendário
const CALENDARIO_COR_RESERVA = '#3788d8';
const CALENDARIO_COR_MANUTENCAO = '#ff6b35';
const CALENDARIO_COR_DISPONIVEL = '#28a745';

// Limites de paginação
const PAGINACAO_PADRAO = 20;
const PAGINACAO_MAXIMA = 100;

// Timeouts
const SESSAO_TIMEOUT = 3600; // 1 hora
const TOKEN_RESET_SENHA_TIMEOUT = 3600; // 1 hora

// Rate limiting
const RATE_LIMIT_REQUESTS = 60;
const RATE_LIMIT_WINDOW = 60; // segundos