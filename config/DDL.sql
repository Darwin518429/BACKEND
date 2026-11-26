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
    password VARCHAR(255) NOT NULL,
    data_registre TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_usuaris PRIMARY KEY(id_usuari),
    CONSTRAINT uk_usuaris_email UNIQUE(email)
);



-- =================================
-- TAULA CARPETA 
-- =================================

CREATE TABLE carpeta (
    id_carpeta INT AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    id_usuari INT NOT NULL,
    id_carpeta_pare INT NULL,
    data_creacio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

	CONSTRAINT pk_carpeta PRIMARY KEY(id_carpeta),
    CONSTRAINT fk_carpeta_usuari
        FOREIGN KEY (id_usuari)
        REFERENCES usuario(id_usuari)
        ON DELETE CASCADE,

    CONSTRAINT fk_carpeta_pare
        FOREIGN KEY (id_carpeta_pare)
        REFERENCES carpeta(id_carpeta)
        ON DELETE CASCADE
);

-- =================================
-- TAULA DOCUMENTO
-- =================================

CREATE TABLE document (
    id_document INT AUTO_INCREMENT,
    titol VARCHAR(20) NOT NULL,
    contingut LONGTEXT,
    id_usuari INT NOT NULL,
    id_carpeta INT NULL,
    data_creacio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_modificacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
        
	CONSTRAINT pk_document PRIMARY KEY(id_document),
    CONSTRAINT fk_document_usuari
        FOREIGN KEY (id_usuari)
        REFERENCES usuari(id_usuari)
        ON DELETE CASCADE,

    CONSTRAINT fk_document_carpeta
        FOREIGN KEY (id_carpeta)
        REFERENCES carpeta(id_carpeta)
        ON DELETE SET NULL
);
