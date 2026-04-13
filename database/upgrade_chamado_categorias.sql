-- Upgrade de categorias de chamados

CREATE TABLE IF NOT EXISTS chamado_categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria VARCHAR(120) NOT NULL,
    setor_responsavel VARCHAR(50) NOT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_chamado_categorias_categoria (categoria)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO chamado_categorias (categoria, setor_responsavel, ativo)
SELECT 'TV', 'NTI', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM chamado_categorias WHERE categoria = 'TV');

INSERT INTO chamado_categorias (categoria, setor_responsavel, ativo)
SELECT 'Ponto de Rede', 'NTI', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM chamado_categorias WHERE categoria = 'Ponto de Rede');

INSERT INTO chamado_categorias (categoria, setor_responsavel, ativo)
SELECT 'Cabo HDMI', 'NTI', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM chamado_categorias WHERE categoria = 'Cabo HDMI');

INSERT INTO chamado_categorias (categoria, setor_responsavel, ativo)
SELECT 'Troca de Teclado', 'NTI', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM chamado_categorias WHERE categoria = 'Troca de Teclado');

INSERT INTO chamado_categorias (categoria, setor_responsavel, ativo)
SELECT 'Troca de Mouse', 'NTI', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM chamado_categorias WHERE categoria = 'Troca de Mouse');

INSERT INTO chamado_categorias (categoria, setor_responsavel, ativo)
SELECT 'Datashow', 'NTI', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM chamado_categorias WHERE categoria = 'Datashow');

INSERT INTO chamado_categorias (categoria, setor_responsavel, ativo)
SELECT 'Ar-condicionado', 'Apoio', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM chamado_categorias WHERE categoria = 'Ar-condicionado');

INSERT INTO chamado_categorias (categoria, setor_responsavel, ativo)
SELECT 'Abrir Sala', 'Apoio', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM chamado_categorias WHERE categoria = 'Abrir Sala');

INSERT INTO chamado_categorias (categoria, setor_responsavel, ativo)
SELECT 'Tomada', 'Manutenção', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM chamado_categorias WHERE categoria = 'Tomada');

INSERT INTO chamado_categorias (categoria, setor_responsavel, ativo)
SELECT 'Lâmpada Queimada', 'Manutenção', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM chamado_categorias WHERE categoria = 'Lâmpada Queimada');

INSERT INTO chamado_categorias (categoria, setor_responsavel, ativo)
SELECT 'Piso Tátil Solto', 'Manutenção', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM chamado_categorias WHERE categoria = 'Piso Tátil Solto');

INSERT INTO chamado_categorias (categoria, setor_responsavel, ativo)
SELECT 'Problema em Porta', 'Manutenção', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM chamado_categorias WHERE categoria = 'Problema em Porta');

INSERT INTO chamado_categorias (categoria, setor_responsavel, ativo)
SELECT 'Instalação de Suporte de TV', 'Manutenção', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM chamado_categorias WHERE categoria = 'Instalação de Suporte de TV');

INSERT INTO chamado_categorias (categoria, setor_responsavel, ativo)
SELECT 'Troca de Teto', 'Manutenção', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM chamado_categorias WHERE categoria = 'Troca de Teto');

INSERT INTO chamado_categorias (categoria, setor_responsavel, ativo)
SELECT 'Infraestrutura', 'Manutenção', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM chamado_categorias WHERE categoria = 'Infraestrutura');
