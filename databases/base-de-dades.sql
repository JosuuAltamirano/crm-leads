-- L'arxiu està en UTF-8: sense açò MySQL el llig com a latin1 i trenca els accents
SET NAMES utf8mb4;

CREATE TABLE leads (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telefon VARCHAR(20) NULL,
    empresa VARCHAR(100) NULL,
    serveis JSON NOT NULL,
    pressupost DECIMAL(10,2) NOT NULL,
    missatge TEXT NULL,
    document VARCHAR(255) NULL,
    estat ENUM('nou','contactat','tancat') NOT NULL DEFAULT 'nou',
    important TINYINT(1) NOT NULL DEFAULT 0,
    arxivat TINYINT(1) NOT NULL DEFAULT 0,
    data_creacio TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE usuaris (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuari VARCHAR(50) NOT NULL,
    contrasenya VARCHAR(255) NOT NULL,
    rol ENUM('comercial','administrador') NOT NULL DEFAULT 'comercial',
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuari (usuari)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE notes (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    lead_id INT UNSIGNED NOT NULL,
    usuari_id INT UNSIGNED NOT NULL,
    text VARCHAR(500) NOT NULL,
    data_creacio TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_lead (lead_id),
    FOREIGN KEY (lead_id) REFERENCES leads(id) ON DELETE CASCADE,
    FOREIGN KEY (usuari_id) REFERENCES usuaris(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Usuaris de prova: ana / Comercial2026!  ·  marc / Admin2026!
INSERT INTO usuaris (usuari, contrasenya, rol) VALUES
('ana',  '$2y$10$/GHjf6WH9hfrjOvmS/qE6uIm9npY7bSiM8xTcE3Jwp9q8qh2WIf1m', 'comercial'),
('marc', '$2y$10$/MXBuwgAICZusbrAw5axvet6FDWzVQ.ymWgyLmBzCsTDVnXb9uuNK', 'administrador');

INSERT INTO leads (nom, email, telefon, empresa, serveis, pressupost, missatge, estat) VALUES
('Aina Soler',    'aina@textils.exemple',    '600123456', 'Tèxtils S.L.',   '["Web","SEO"]',   4500.00,  'Volem renovar la web corporativa.', 'nou'),
('Marc Climent',  'marc@econova.exemple',    NULL,        'Econova',        '["App mòbil"]',   800.00,   NULL,                                'contactat'),
('Laura Sanchis', 'laura@innovacio.exemple', '611987654', 'Innovació Tech', '["Cloud","Web"]', 12000.00, 'Necessitem migrar a la núvol.',     'tancat');

INSERT INTO notes (lead_id, usuari_id, text) VALUES
(1, 1, 'Vol un pressupost'),
(1, 2, 'Pressupost fet'),
(2, 1, 'No ho té clar');
