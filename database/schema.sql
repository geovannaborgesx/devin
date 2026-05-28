-- Schema do Sistema de Gestao de Funcionarios

CREATE TABLE IF NOT EXISTS funcionarios (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    cpf VARCHAR(14) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    cargo VARCHAR(100) DEFAULT '',
    departamento VARCHAR(100) DEFAULT '',
    salario_bruto DECIMAL(10,2) DEFAULT 0.00,
    vale_transporte DECIMAL(10,2) DEFAULT 0.00,
    vale_alimentacao DECIMAL(10,2) DEFAULT 0.00,
    data_admissao DATE DEFAULT (date('now')),
    role VARCHAR(20) DEFAULT 'funcionario',
    ativo BOOLEAN DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS registros_ponto (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    funcionario_id INTEGER NOT NULL,
    data DATE NOT NULL,
    hora_entrada TIME,
    hora_saida TIME,
    is_hora_extra BOOLEAN DEFAULT 0,
    observacao TEXT DEFAULT '',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (funcionario_id) REFERENCES funcionarios(id)
);

CREATE TABLE IF NOT EXISTS feriados (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    data DATE NOT NULL UNIQUE,
    descricao VARCHAR(200) NOT NULL
);

CREATE TABLE IF NOT EXISTS folha_pagamento (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    funcionario_id INTEGER NOT NULL,
    mes INTEGER NOT NULL,
    ano INTEGER NOT NULL,
    salario_bruto DECIMAL(10,2) NOT NULL,
    inss DECIMAL(10,2) DEFAULT 0.00,
    irrf DECIMAL(10,2) DEFAULT 0.00,
    vale_transporte DECIMAL(10,2) DEFAULT 0.00,
    vale_alimentacao DECIMAL(10,2) DEFAULT 0.00,
    outros_descontos DECIMAL(10,2) DEFAULT 0.00,
    horas_extras_valor DECIMAL(10,2) DEFAULT 0.00,
    salario_liquido DECIMAL(10,2) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (funcionario_id) REFERENCES funcionarios(id),
    UNIQUE(funcionario_id, mes, ano)
);

CREATE TABLE IF NOT EXISTS mensagens_chat (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    remetente_id INTEGER NOT NULL,
    destinatario_id INTEGER NOT NULL,
    mensagem TEXT NOT NULL,
    lida BOOLEAN DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (remetente_id) REFERENCES funcionarios(id),
    FOREIGN KEY (destinatario_id) REFERENCES funcionarios(id)
);

CREATE TABLE IF NOT EXISTS desempenho_empresa (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    mes INTEGER NOT NULL,
    ano INTEGER NOT NULL,
    receita DECIMAL(12,2) DEFAULT 0.00,
    despesas DECIMAL(12,2) DEFAULT 0.00,
    lucro DECIMAL(12,2) DEFAULT 0.00,
    num_funcionarios INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(mes, ano)
);

-- Inserir feriados nacionais de 2026
INSERT OR IGNORE INTO feriados (data, descricao) VALUES
    ('2026-01-01', 'Confraternizacao Universal'),
    ('2026-02-16', 'Carnaval'),
    ('2026-02-17', 'Carnaval'),
    ('2026-04-03', 'Sexta-feira Santa'),
    ('2026-04-21', 'Tiradentes'),
    ('2026-05-01', 'Dia do Trabalho'),
    ('2026-06-04', 'Corpus Christi'),
    ('2026-09-07', 'Independencia do Brasil'),
    ('2026-10-12', 'Nossa Senhora Aparecida'),
    ('2026-11-02', 'Finados'),
    ('2026-11-15', 'Proclamacao da Republica'),
    ('2026-12-25', 'Natal');

-- Inserir admin padrao (senha: admin123)
INSERT OR IGNORE INTO funcionarios (nome, email, telefone, cpf, senha, cargo, departamento, salario_bruto, role)
VALUES ('Administrador', 'admin@empresa.com', '(11) 99999-0000', '000.000.000-00',
        '$2y$10$4XnCRN5XloWcolrBJ5ZXruufyqRk7oXhtP8a4kPZXggYVHmKbVJuG',
        'Administrador', 'Diretoria', 15000.00, 'admin');

-- Inserir dados de exemplo para desempenho
INSERT OR IGNORE INTO desempenho_empresa (mes, ano, receita, despesas, lucro, num_funcionarios) VALUES
    (1, 2026, 150000.00, 95000.00, 55000.00, 25),
    (2, 2026, 165000.00, 98000.00, 67000.00, 27),
    (3, 2026, 180000.00, 102000.00, 78000.00, 28),
    (4, 2026, 175000.00, 100000.00, 75000.00, 30),
    (5, 2026, 195000.00, 108000.00, 87000.00, 32);
