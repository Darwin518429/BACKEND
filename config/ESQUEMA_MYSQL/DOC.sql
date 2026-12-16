-- ============================================================
--  2/2  DOCUMENTS DE PROVA (executa aquest DESPRÉS de usuaris-prova.sql)
--  Cada bloc busca l'id de l'usuari pel seu email.
-- ============================================================

-- ── ADMIN: Admin WinDocs ──
SET @u = (SELECT id_usuari FROM usuari WHERE email = 'admin@windocs.test');
INSERT INTO document (titol, contingut, id_usuari, privat) VALUES
('Normes de la plataforma', '<p>Respecta els altres usuaris i no comparteixis dades personals.</p>', @u, 0),
('Guia ràpida de WinDocs', '<ol><li>Crea un document</li><li>Escriu</li><li>Desa</li></ol>', @u, 0),
('Notes internes admin', '<p>Revisar usuaris inactius cada mes.</p>', @u, 1);

-- ── USUARI: Laura Martí ──
SET @u = (SELECT id_usuari FROM usuari WHERE email = 'laura@windocs.test');
INSERT INTO document (titol, contingut, id_usuari, privat) VALUES
('Apunts de PHP', '<p>Les <b>sessions</b> guarden dades al servidor.</p>', @u, 0),
('Apunts de SQL', '<p><i>INNER JOIN</i> uneix dues taules per una columna.</p>', @u, 0),
('Rutes per Montserrat', '<p>La ruta dels monestirs és la més fàcil.</p>', @u, 0),
('Llista de la compra', '<ul><li>Llet</li><li>Pa</li><li>Cafè</li></ul>', @u, 1),
('Diari personal', '<p>Avui ha estat un bon dia.</p>', @u, 1),
('Receptes de pa', '<ul><li>Farina</li><li>Aigua</li><li>Llevat</li></ul>', @u, 0),
('Plantes d''interior', '<p>Els potus necessiten poca aigua.</p>', @u, 0);

-- ── USUARI: Marc Puig ──
SET @u = (SELECT id_usuari FROM usuari WHERE email = 'marc@windocs.test');
INSERT INTO document (titol, contingut, id_usuari, privat) VALUES
('Guia de Git', '<p><b>git add</b>, <b>git commit</b>, <b>git push</b>.</p>', @u, 0),
('Trucs de VS Code', '<p>Ctrl+D selecciona la següent coincidència.</p>', @u, 0),
('Apunts de JavaScript', '<p><b>addEventListener</b> escolta esdeveniments.</p>', @u, 0),
('Comandes de Linux', '<p><b>ls</b>, <b>cd</b>, <b>grep</b>.</p>', @u, 0),
('Pressupost del mes', '<p>Lloguer, menjar i transport.</p>', @u, 1),
('Videojocs favorits', '<ol><li>Zelda</li><li>Hollow Knight</li></ol>', @u, 0);

-- ── USUARI: Sofia García ──
SET @u = (SELECT id_usuari FROM usuari WHERE email = 'sofia@windocs.test');
INSERT INTO document (titol, contingut, id_usuari, privat) VALUES
('Viatge al Japó', '<p>Visitar <b>Kioto</b> a la primavera.</p>', @u, 0),
('Receptes veganes', '<p>Curri de cigrons en 20 minuts.</p>', @u, 0),
('Apunts de disseny', '<p>Menys és més: fes servir <u>espai en blanc</u>.</p>', @u, 0),
('Sèries recomanades', '<ul><li>Dark</li><li>Arcane</li></ul>', @u, 0),
('Contrasenyes NO', '<p>Això no es guarda aquí.</p>', @u, 1),
('Rutina d''estudi', '<ol><li>Pomodoro</li><li>Repassar</li></ol>', @u, 0),
('Apunts de CSS', '<p><i>Flexbox</i> per a files, <i>Grid</i> per a quadrícules.</p>', @u, 0);

-- ── USUARI: Pau Vidal ──
SET @u = (SELECT id_usuari FROM usuari WHERE email = 'pau@windocs.test');
INSERT INTO document (titol, contingut, id_usuari, privat) VALUES
('Entrenament de futbol', '<p>Escalfament de 15 minuts sempre.</p>', @u, 0),
('Història de Catalunya', '<p>El 1714 i la Guerra de Successió.</p>', @u, 0),
('Música per córrer', '<ul><li>Rock</li><li>Electrònica</li></ul>', @u, 0),
('Apunts de xarxes', '<p>Una <b>IP</b> identifica un dispositiu.</p>', @u, 0),
('Idees de regals', '<ol><li>Llibre</li><li>Samarreta</li></ol>', @u, 1);

-- ── USUARI: Joan Roca (molts documents, per provar la paginació) ──
SET @u = (SELECT id_usuari FROM usuari WHERE email = 'joan@windocs.test');
INSERT INTO document (titol, contingut, id_usuari, privat) VALUES
('Tema 1: Introducció', '<p>Què és la programació web.</p>', @u, 0),
('Tema 2: HTML', '<p>Etiquetes i estructura.</p>', @u, 0),
('Tema 3: CSS', '<p>Selectors i propietats.</p>', @u, 0),
('Tema 4: JavaScript', '<p>Variables i funcions.</p>', @u, 0),
('Tema 5: PHP', '<p>Servidor i formularis.</p>', @u, 0),
('Tema 6: Bases de dades', '<p>Taules, claus i relacions.</p>', @u, 0),
('Tema 7: Sessions', '<p>session_start i $_SESSION.</p>', @u, 0),
('Tema 8: Cookies', '<p>setcookie i $_COOKIE.</p>', @u, 0),
('Tema 9: PDO', '<p>prepare, bindValue i execute.</p>', @u, 0),
('Tema 10: MVC', '<p>Model, vista i controlador.</p>', @u, 0),
('Tema 11: Seguretat', '<p>Hash de contrasenyes i XSS.</p>', @u, 0),
('Tema 12: AJAX', '<p>fetch i JSON.</p>', @u, 0),
('Exercicis pendents', '<p>Fer la pràctica 4.</p>', @u, 1),
('Notes de classe', '<p>Entregar divendres.</p>', @u, 1),
('Dubtes per al profe', '<p>Com funciona el SameSite?</p>', @u, 1);