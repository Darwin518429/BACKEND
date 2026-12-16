<?php
require_once __DIR__ . "/cookies.php";
require_once __DIR__ . "/../service/UsuariService.php";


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
            'samesite' => 'Lax',                        // Protecció CSRF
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

    // Si no ha iniciat sessió, prova amb la cookie "Recorda'm".
    // Si tampoc n'hi ha → null (no ha iniciat sessió)
    if (!isset($_SESSION['id_user']) && !entrarAmbRememberMe()) {
        return null;
    }

    // TIMEOUT: si fa més de 30 minuts que no fa res → tancar sessió
    $timeout = 30 * 60;   // 30 minuts (en segons)
    if (isset($_SESSION['ultima_activitat']) && time() - $_SESSION['ultima_activitat'] > $timeout) {
        logout();
        header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/Login.php?timeout=1");
        exit;
    }

    // Guardar l'hora d'aquesta activitat
    $_SESSION['ultima_activitat'] = time();

    // REGENERAR L'ID cada 5 minuts
    $interval = 5 * 60;   // 5 minuts
    if (!isset($_SESSION['ultima_regeneracio']) || time() - $_SESSION['ultima_regeneracio'] > $interval) {
        session_regenerate_id(true);
        $_SESSION['ultima_regeneracio'] = time();
    }

    return $_SESSION['id_user'];
}

function logout(): void
{
    startSession();              // 1. Obre la sessió

    $_SESSION = [];              // 2. Buida les dades de la sessió

    esborrarCookie('PHPSESSID'); // 3. Esborra la cookie de sessió del navegador

    session_destroy();           // 4. Esborra l'arxiu de la sessió al servidor
}

// Si no hi ha sessió però sí cookie "rememberme" vàlida : obre la sessió sola
function entrarAmbRememberMe(): bool
{
    if (empty($_COOKIE['rememberme'])) return false;

    try {
        $usuari = (new UsuariService())->usuariPerRememberMe($_COOKIE['rememberme']);

        if ($usuari === null) {
            esborrarCookie('rememberme');
            return false;
        }

        startSessionByUserId($usuari->getIdUsuari(), $usuari->getNom(), $usuari->getEmail());
        $_SESSION['ultima_activitat'] = time();
        return true;

    } catch (Exception $e) {
        // BD apagada o error: no entra amb la cookie, però la pàgina no es trenca
        error_log($e->getMessage());
        return false;
    }
}


// És admin? (si la BD falla, diem que NO, per seguretat)
function esAdminSegur(int $id): bool
{
    try {
        return (new UsuariService())->esAdmin($id);
    } catch (Exception $e) {
        error_log($e->getMessage());
        return false;
    }
}

// PER A PÀGINES: si no és admin, el porta al home
function requireAdmin(): int
{
    $id = getSessionUserId();

    if ($id === null || !esAdminSegur($id)) {
        header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
        exit;
    }
    return $id;
}

// PER A L'API (fetch): si no és admin, respon amb un error en JSON
function requireAdminJson(): int
{
    header('Content-Type: application/json');
    $id = getSessionUserId();

    if ($id === null || !esAdminSegur($id)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'No tens permís']);
        exit;
    }
    return $id;
}


// GUARDAR un missatge a la sessió (sobreviu a la redirecció)
function guardarMissatge(string $tipus, string $text): void
{
    // Només deixem guardar els 3 tipus que existeixen
    if ($tipus !== 'correcte' && $tipus !== 'avis' && $tipus !== 'error') {
        return;
    }

    startSession();
    $_SESSION['missatges'][$tipus] = $text;
}

// LLEGIR un missatge i ESBORRAR-LO (així només es mostra un cop)
// Retorna el text, o null si no n'hi ha cap d'aquest tipus
function llegirMissatge(string $tipus): ?string
{
    startSession();

    if (!isset($_SESSION['missatges'][$tipus])) {
        return null;
    }

    $text = $_SESSION['missatges'][$tipus];
    unset($_SESSION['missatges'][$tipus]);    // l'esborrem: ja s'ha llegit

    return $text;
}