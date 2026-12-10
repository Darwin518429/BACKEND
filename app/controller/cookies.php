<?php


function crearCookie(
    string $nom,                 // Nom de la cookie
    string $valor = "",          // Valor de la cookie
    int $dies = 30,              // Dies fins que caduca (0 = en tancar el navegador)
    string $path = "/",          // Path vàlid per a la cookie
    string $domini = "",         // Domini vàlid
    bool $secure = false,        // Només per HTTPS (true quan en tinguis)
    bool $httponly = true,       // No accessible per JavaScript
    string $samesite = "Lax"     // SameSite: 'Lax', 'Strict' o 'None'
): bool {
    $expires = $dies > 0 ? time() + 60 * 60 * 24 * $dies : 0;

    return setcookie($nom, $valor, [
        'expires'  => $expires,
        'path'     => $path,
        'domain'   => $domini,
        'secure'   => $secure,
        'httponly' => $httponly,
        'samesite' => $samesite,
    ]);
}


function esborrarCookie(string $nom): void
{
    setcookie($nom, '', time() - 3600, '/');
}
?>