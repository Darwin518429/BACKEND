<?php
require_once __DIR__ . "/cookies.php";


function startSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        //CONFIG DE COOKIE DE SESSIO 
                session_set_cookie_params([
            'lifetime' => 0,                            // Fins que es tanca el navegador
            'path'     => '/',                          // Tota la web
            'domain'   => '',                           // Només aquesta web del domini amb '' no $_SERVER['HTTP_HOST'](Permetre tambe subdominis) 
            'secure'   => !empty($_SERVER['HTTPS']),    // Només HTTPS, si n'hi ha
            'httponly' => true,                         // No accessible per JS
            'samesite' => 'Strict',                     // Protecció CSRF
        ]);
    //config de la sessio  te mes parametes pero son per la cookie de session (ja el tinc  configurat)
session_start([
    'use_strict_mode'  => true,   // Només IDs creats pel servidor
    'use_only_cookies' => true,   // L'ID només per cookie, mai a la URL
]);
    }
}

function startSessionByUserId(int $idUser, string $nom, string $email): void
{
    startSession();
    session_regenerate_id(true);
    $_SESSION['id_user'] = $idUser;
    $_SESSION['nom']     = $nom;
    $_SESSION['email']   = $email;
}

function getSessionUserId(): ?int
{
    startSession();
    return $_SESSION['id_user'] ?? null;
}

function logout(): void
{
    startSession();             // 1. Obre la sessió

    $_SESSION = [];             // 2. Buida les dades de la sessió

    esborrarCookie('PHPSESSID'); // 3. Esborra la cookie de sessió del navegador

    session_destroy();          // 4. Esborra l'arxiu de la sessió al servidor
}
?>