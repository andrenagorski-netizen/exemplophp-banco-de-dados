-- Criação da tabela de clientes
CREATE TABLE tb_clientes(
    -- Chave primária: ID único para cada cliente, incrementado automaticamente
    id INT NOT NULL AUTO_INCREMENT,
    
    -- Nome do cliente (obrigatório, até 40 caracteres)
    nm_nome VARCHAR(40) NOT NULL,
    
    -- Endereço do cliente (opcional, até 40 caracteres)
    ds_endereco VARCHAR(40),
    
    -- Número de telefone (opcional, até 15 caracteres)
    nr_telefone VARCHAR(15),
    
    -- Endereço de e-mail (opcional, até 80 caracteres)
    ds_email VARCHAR(80),
    
    -- Estado civil (0 ou 1, indicando se é casado ou não)
    ds_estcivil TINYINT(1) DEFAULT 0,
    
    -- Definição da chave primária
    CONSTRAINT pk_clientes PRIMARY KEY(id)
);