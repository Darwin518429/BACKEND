DROP DATABASE IF EXISTS bd_docs;
CREATE DATABASE bd_docs;
USE bd_docs;

-- =================================
-- TAULA USUARIS
-- =================================

CREATE TABLE usuari (
    id_usuari INT AUTO_INCREMENT NOT NULL,
    nom VARCHAR(100) NOT NULL,
    cognom VARCHAR(100) NOT NULL, 
    email VARCHAR(150) NOT NULL ,
    password VARCHAR(255)  NULL,
    social_provider VARCHAR(20) NULL,
    data_registre TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    admin  BOOLEAN NOT NULL DEFAULT FALSE,
    CONSTRAINT pk_usuaris PRIMARY KEY(id_usuari),
    CONSTRAINT uk_usuaris_email UNIQUE(email)
);




-- =================================
-- TAULA DOCUMENTO
-- =================================

CREATE TABLE document (
    id_document         INT AUTO_INCREMENT,
    titol               VARCHAR(100) NOT NULL,
    contingut           LONGTEXT,
    id_usuari           INT NOT NULL,
    privat              BOOLEAN NOT NULL DEFAULT TRUE,
    data_creacio        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT pk_document PRIMARY KEY (id_document),

    -- Un usuari no pot tenir dos documents amb el mateix títol
    CONSTRAINT uk_document_usuari_titol UNIQUE (id_usuari, titol),

    CONSTRAINT fk_document_usuari
        FOREIGN KEY (id_usuari)
        REFERENCES usuari (id_usuari)
        ON DELETE CASCADE
);

CREATE TABLE remember_token (
    id_token    INT AUTO_INCREMENT,
    user_id    INT NOT NULL,
    token_hash CHAR(64) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    CONSTRAINT pk_remember_token PRIMARY KEY (id_token),
    CONSTRAINT fk_remember_usuari FOREIGN KEY (user_id) 
    REFERENCES usuari(id_usuari) 
    ON DELETE CASCADE
);