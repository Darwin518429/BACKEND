<?php
// VALIDACIONS COMUNES (login, registre i perfil)
// Cada funció afegeix l'error a l'array $errors si n'hi ha.

// EMAIL: obligatori i amb format vàlid
function comprovarEmail(string $email, array &$errors, string $camp = 'mail'): void
{
    if ($email === '') {
        $errors[$camp] = "Es obligatori posar el correu";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[$camp] = "L'email no és vàlid";
    }
}

// NOM o COGNOM: obligatori, entre 3 i 15 lletres
function comprovarNom(string $text, array &$errors, string $camp): void
{
    if ($text === '') {
        $errors[$camp] = "Camp obligatori";
    } elseif (!preg_match('/^[a-zA-ZÀ-ÿ]{3,15}$/u', $text)) {
        $errors[$camp] = "Format incorrecte, entre 3 i 15 lletres";
    }
}

// CONTRASENYA NOVA: entre 8 i 30 caràcters, amb almenys una lletra i un número
function comprovarPassword(string $pass, array &$errors, string $camp = 'pass'): void
{
    if ($pass === '') {
        $errors[$camp] = "Es obligatori posar la contrasenya";
    } elseif (strlen($pass) < 8 || strlen($pass) > 30) {
        $errors[$camp] = "Ha de tenir entre 8 i 30 caràcters";
    } elseif (!preg_match('/[a-zA-Z]/', $pass) || !preg_match('/[0-9]/', $pass)) {
        $errors[$camp] = "Ha de tenir almenys una lletra i un número";
    }
}

// LES DUES CONTRASENYES HAN DE SER IGUALS
function comprovarIguals(string $pass, string $pass2, array &$errors, string $camp = 'pass_2'): void
{
    if ($pass !== $pass2) {
        $errors[$camp] = "No són la mateixa contrasenya";
    }
}

// NETEJAR L'EMAIL (treure espais i caràcters no permesos)
function netejarEmail(string $email): string
{
    return filter_var(trim($email), FILTER_SANITIZE_EMAIL);
}

// Pregunta a Google si l'usuari ha marcat correctament el reCAPTCHA
function isCaptchaValid(string $resposta): bool
{
    if ($resposta === '') {
        return false;
    }

    $dades = http_build_query([
        'secret'   => RECAPTCHA_SECRET_KEY,
        'response' => $resposta,
    ]);

    $context = stream_context_create(['http' => [
        'method'  => 'POST',
        'header'  => 'Content-Type: application/x-www-form-urlencoded',
        'content' => $dades,
    ]]);

    $json = @file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, $context);
    if ($json === false) {
        return false;
    }

    $resultat = json_decode($json, true);
    return !empty($resultat['success']);
}