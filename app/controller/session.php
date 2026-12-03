<?php

function startSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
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