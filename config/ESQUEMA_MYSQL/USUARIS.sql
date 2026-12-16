-- ============================================================
--  1/2  USUARIS DE PROVA (executa aquest PRIMER)
--  Contrasenya de TOTS: Password1
--  Requereix la columna admin:
--    ALTER TABLE usuari ADD admin BOOLEAN NOT NULL DEFAULT FALSE;
-- ============================================================

SET @pass = '$2y$10$hBHfKs3edxsFaJRU5G1nkuPgIIWiQ8VWH1z9bpNYCe33.a2rBR7Hu';

INSERT INTO usuari (nom, cognom, email, password, admin) VALUES
('Admin', 'WinDocs', 'admin@windocs.test', @pass, TRUE),
('Laura', 'Martí', 'laura@windocs.test', @pass, FALSE),
('Marc', 'Puig', 'marc@windocs.test', @pass, FALSE),
('Sofia', 'García', 'sofia@windocs.test', @pass, FALSE),
('Pau', 'Vidal', 'pau@windocs.test', @pass, FALSE),
('Nora', 'Serra', 'nora@windocs.test', @pass, FALSE),
('Joan', 'Roca', 'joan@windocs.test', @pass, FALSE);