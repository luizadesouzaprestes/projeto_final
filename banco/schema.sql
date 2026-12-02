-- =========================================================
-- Acervo Totem - Script de criação do banco de dados
-- Executado automaticamente pelo MySQL na PRIMEIRA vez que
-- o container sobe (pasta /docker-entrypoint-initdb.d)
-- =========================================================

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS acervo_totem
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE acervo_totem;

-- usuarios: guarda os 2 papéis com login (visitante e artista)
CREATE TABLE IF NOT EXISTS usuarios (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nome          VARCHAR(100) NOT NULL,
    email         VARCHAR(100) NOT NULL UNIQUE,
    telefone      VARCHAR(20)  NULL,
    senha         VARCHAR(255) NOT NULL,
    tipo_conta    ENUM('visitante', 'artista') NOT NULL DEFAULT 'visitante',
    data_cadastro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- perfil_artista: dados extras de quem é artista (1 para 1)
CREATE TABLE IF NOT EXISTS perfil_artista (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id    INT NOT NULL UNIQUE,
    descricao     TEXT NULL,
    redes_sociais VARCHAR(255) NULL,
    foto_perfil   VARCHAR(255) NULL,
    CONSTRAINT fk_perfil_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- convites: tokens distribuídos para ONGs / coletivos
CREATE TABLE IF NOT EXISTS convites (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    codigo       VARCHAR(30) NOT NULL UNIQUE,
    instituicao  VARCHAR(150) NULL,
    usado        TINYINT(1) NOT NULL DEFAULT 0,
    usado_por    INT NULL,
    data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data_uso     DATETIME NULL,
    CONSTRAINT fk_convite_usuario FOREIGN KEY (usado_por)
        REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- obras: cada arte enviada por um artista
CREATE TABLE IF NOT EXISTS obras (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    artista_id       INT NOT NULL,
    titulo           VARCHAR(150) NOT NULL,
    descricao        TEXT NULL,
    imagem_url       VARCHAR(255) NOT NULL,
    estilo_exposicao VARCHAR(30) NOT NULL DEFAULT 'borda-branca',
    data_criacao     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_obra_artista FOREIGN KEY (artista_id)
        REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- interacoes: curtidas, favoritos e intenções de compra
CREATE TABLE IF NOT EXISTS interacoes (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id     INT NOT NULL,
    obra_id        INT NOT NULL,
    tipo_interacao ENUM('curtida', 'favorito', 'intencao_compra') NOT NULL,
    mensagem       TEXT NULL,
    data_interacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_interacao_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id) ON DELETE CASCADE,
    CONSTRAINT fk_interacao_obra FOREIGN KEY (obra_id)
        REFERENCES obras(id) ON DELETE CASCADE,
    -- impede curtir/favoritar a mesma obra duas vezes
    CONSTRAINT uq_interacao UNIQUE (usuario_id, obra_id, tipo_interacao)
) ENGINE=InnoDB;

-- Convites de exemplo (para testes e para a apresentação)
INSERT INTO convites (codigo, instituicao) VALUES
    ('TOTEM-2026-A1B2', 'Coletivo Cultural Exemplo'),
    ('TOTEM-2026-C3D4', 'Coletivo Cultural Exemplo'),
    ('TOTEM-2026-E5F6', 'ONG Arte Viva (exemplo)');