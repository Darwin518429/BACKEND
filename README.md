# WinDocs

WinDocs és una aplicació web per crear, editar i organitzar documents de text. Cada usuari té el seu espai privat, i pot decidir quins documents vol compartir públicament amb la resta.

## Funcionalitats

- **Registre i inici de sessió** amb correu i contrasenya.
- **Inici de sessió amb GitHub i Google.**
- **Recorda'm**: manté la sessió oberta durant 30 dies.
- **reCAPTCHA** després de 3 intents de login fallits.
- **Tancament de sessió automàtic** després de 30 minuts d'inactivitat.
- **Documents**: crear, editar (amb negreta, cursiva, llistes i alineació), desar i esborrar.
- **Documents públics i privats**: els públics es poden llegir sense iniciar sessió.
- **Paginació**, amb la quantitat de documents per pàgina a triar.
- **Ordenació**: més recents, més antics, A → Z i Z → A.
- **Cerca** pel títol i pel contingut.
- **Perfil**: canviar el nom, el correu i la contrasenya.
- **Panell d'administració**: l'usuari administrador pot veure i esborrar usuaris.
- **Notificacions** d'èxit, d'avís i d'error.

## Tecnologies

- **PHP** (sense framework) amb **PDO** i MySQL
- **Tailwind CSS**
- **JavaScript** i **jQuery** (AJAX al panell d'administració)
- **HybridAuth** (login amb GitHub i Google), instal·lat amb **Composer**

## Estructura

```
pt04_Darwin_Biag/
├── app/
│   ├── controller/   → controladors (reben la petició i decideixen què mostrar)
│   │   ├── api/      → respostes en JSON per a l'AJAX
│   │   └── oauth/    → login amb GitHub i Google
│   ├── service/      → regles de l'aplicació (validacions, permisos)
│   ├── dao/          → consultes a la base de dades
│   ├── model/        → entitats (Usuari, Document)
│   └── view/         → vistes i components (capçalera, notificacions...)
├── config/           → connexió a la BD i configuració
├── public/           → CSS, JavaScript i imatges
├── vendor/           → llibreries de Composer
└── index.php         → pàgina pública (documents públics)
```

## Instal·lació

1. Copia el projecte dins de `htdocs` de **XAMPP**.
2. Engega **Apache** i **MySQL** des del panell de XAMPP.
3. Crea la base de dades a **phpMyAdmin** i importa l'script SQL del projecte.
4. Instal·la les llibreries:
   ```
   composer install
   ```
5. Crea l'arxiu `config/env.php` amb les teves claus (no es puja al repositori):
   ```php
   <?php
   define('GITHUB_CLIENT_ID', '...');
   define('GITHUB_CLIENT_SECRET', '...');
   define('GOOGLE_CLIENT_ID', '...');
   define('GOOGLE_CLIENT_SECRET', '...');
   define('RECAPTCHA_SITE_KEY', '...');
   define('RECAPTCHA_SECRET_KEY', '...');
   ```
6. Obre al navegador:
   ```
   http://localhost/Practicas/Backend/pt04_Darwin_Biag/
   ```

## Dades de prova

Si importes els scripts de prova (`usuaris-prova.sql` i `documents-prova.sql`), pots entrar amb aquests usuaris. La contrasenya de tots és `Password1`.

| Usuari | Correu | Rol |
|---|---|---|
| Admin WinDocs | `admin@windocs.test` | Administrador |
| Laura Martí | `laura@windocs.test` | Usuari |
| Joan Roca | `joan@windocs.test` | Usuari (molts documents) |

## Autor

Darwin Biag