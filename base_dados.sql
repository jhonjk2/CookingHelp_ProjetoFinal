-- ============================================================
--  Cooking Help — cria a base de dados de raiz, com dados de exemplo
--  Importar no phpMyAdmin (separador Importar)
-- ============================================================
SET NAMES utf8mb4;

DROP DATABASE IF EXISTS cooking_help;
CREATE DATABASE cooking_help CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cooking_help;

-- Quem usa a aplicação (registo e login). O campo tipo define o perfil.
CREATE TABLE utilizadores (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    nome             VARCHAR(100) NOT NULL,
    email            VARCHAR(150) NOT NULL UNIQUE,
    password         VARCHAR(255) NOT NULL,                 -- hash gerado por password_hash()
    tipo             ENUM('utilizador','admin') NOT NULL DEFAULT 'utilizador',
    consentimento_em DATETIME NULL,                         -- RGPD: data em que aceitou a política
    criado_em        TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Lado "1" da relação 1:N: uma categoria tem várias receitas
CREATE TABLE categorias (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(100) NOT NULL UNIQUE,
    descricao VARCHAR(200) NULL
);

-- Lado "N": cada receita pertence a UMA categoria e (opcionalmente) a um utilizador
CREATE TABLE receitas (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    titulo        VARCHAR(150) NOT NULL,
    categoria_id  INT NOT NULL,
    ingredientes  TEXT NOT NULL,
    preparacao    TEXT NOT NULL,
    tempo         SMALLINT UNSIGNED NOT NULL,               -- minutos
    dificuldade   VARCHAR(30) NOT NULL,
    imagem        VARCHAR(255) NULL,                        -- nome do ficheiro em imagem/ (ou endereço externo)
    utilizador_id INT NULL,
    criado_em     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_receitas_categorias
        FOREIGN KEY (categoria_id) REFERENCES categorias (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,               -- não deixa apagar categorias com receitas
    CONSTRAINT fk_receitas_utilizadores
        FOREIGN KEY (utilizador_id) REFERENCES utilizadores (id)
        ON DELETE SET NULL ON UPDATE CASCADE                -- apagar a conta não apaga a receita, só a desliga
);

-- ------------------------------------------------------------
-- Dados de exemplo
-- ------------------------------------------------------------
-- Administrador:    admin@cookinghelp.local / admin123
-- Utilizador teste: demo@cookinghelp.pt     / Demo1234
INSERT INTO utilizadores (nome, email, password, tipo, consentimento_em) VALUES
    ('Administrador', 'admin@cookinghelp.local', '$2y$12$I9rth.pa5u/nlZEzFwovM.ReRskAYpY7elKzDD38b/T/3W7sY2as.', 'admin', NOW()),
    ('Utilizador de teste', 'demo@cookinghelp.pt', '$2y$12$wtvyr7Br21NfSwx8lFD1EujFE1Q/5l4NumFPTF4aZ5OVbvUr4/V2m', 'utilizador', NOW());

INSERT INTO categorias (nome, descricao) VALUES
    ('Prato Principal', 'Refeições completas de carne, peixe ou vegetarianas'),
    ('Sobremesa', 'Doces, bolos e sobremesas tradicionais'),
    ('Pequeno-almoço', 'Opções rápidas e nutritivas para começar o dia'),
    ('Sopas e Entradas', 'Caldos, cremes e petiscos leves');

INSERT INTO receitas (titulo, categoria_id, ingredientes, preparacao, tempo, dificuldade, imagem, utilizador_id) VALUES
    ('Bacalhau à Brás', 1,
     '400g de bacalhau desfiado\n500g de batata palha\n6 ovos\n2 cebolas grandes\nAzeite, alho, salsa e azeitonas pretas',
     '1. Refogue a cebola e o alho em azeite.\n2. Junte o bacalhau desfiado e deixe cozinhar 5 minutos.\n3. Adicione a batata palha e envolva.\n4. Junte os ovos batidos em lume brando até ficar cremoso. Decore com salsa e azeitonas.',
     35, 'Média', 'https://hg-images.condecdn.net/image/ZVR8vY58x30/crop/810/landscape/f/picture2.jpg', 1),
    ('Arroz de Pato à Antiga', 1,
     '1 pato inteiro\n400g de arroz carolino\n1 chouriço de carne\n1 cebola, 2 dentes de alho, louro e sal',
     '1. Coza o pato com o chouriço e os temperos.\n2. Desfie a carne do pato e coe o caldo.\n3. Coza o arroz no caldo do pato.\n4. Num tabuleiro, alterne camadas de arroz e pato, decore com rodelas de chouriço e leve ao forno a dourar.',
     90, 'Difícil', 'https://www.kikkoman.pt/fileadmin/_processed_/4/2/csm_1189-recipe-Exquisite-duck-and-rice-pot-with-chourico-desktop_7df80cd976.jpg', 1),
    ('Mousse de Chocolate Caseira', 2,
     '200g de chocolate culinário (70% cacau)\n6 ovos\n100g de açúcar\n1 pitada de sal',
     '1. Derreta o chocolate em banho-maria.\n2. Bata as gemas com o açúcar e junte ao chocolate morno.\n3. Bata as claras em castelo com uma pitada de sal.\n4. Envolva delicadamente as claras no preparado de chocolate e leve ao frigorífico por 3 horas.',
     20, 'Fácil', 'https://uploads.leouve.com.br/2026/04/ChatGPT-Image-31-de-mar.-de-2026-15_26_16-1000x667.png', 2),
    ('Panquecas de Aveia e Banana', 3,
     '1 banana madura\n2 ovos\n60g de flocos de aveia\n1 colher de chá de canela',
     '1. Esmague a banana e misture com os ovos, a aveia e a canela.\n2. Aqueça uma frigideira antiaderente.\n3. Verta pequenas porções de massa e cozinhe 2 minutos de cada lado.',
     15, 'Fácil', 'https://images.unsplash.com/photo-1528207776546-365bb710ee93?auto=format&fit=crop&w=1000&q=85', 2);
