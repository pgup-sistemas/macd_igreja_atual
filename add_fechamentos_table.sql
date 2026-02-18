-- Criar tabela de fechamentos mensais
CREATE TABLE IF NOT EXISTS fechamentos_mensais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mes INT NOT NULL,
    ano INT NOT NULL,
    fechado TINYINT(1) NOT NULL DEFAULT 0,
    fechado_por INT,
    fechado_em DATETIME,
    reaberto_por INT,
    reaberto_em DATETIME,
    UNIQUE KEY uniq_mes_ano (mes, ano),
    FOREIGN KEY (fechado_por) REFERENCES usuarios(id),
    FOREIGN KEY (reaberto_por) REFERENCES usuarios(id)
);

-- Executar no phpMyAdmin no banco igreja_macd
