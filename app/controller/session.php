<?php



function startSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
                session_set_cookie_params([
            'lifetime' => 0,                            // Fins que es tanca el navegador
            'path'     => '/',                          // Tota la web
            'domain'   => '',                           // Només aquesta web del domini amb '' no $_SERVER['HTTP_HOST'](Permetre tambe subdominis) 
            'secure'   => !empty($_SERVER['HTTPS']),    // Només HTTPS, si n'hi ha
            'httponly' => true,                         // No accessible per JS
            'samesite' => 'Strict',                     // Protecció CSRF
        ]);
        session_start();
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
    startSession();
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
    }

    session_destroy();
}

?>