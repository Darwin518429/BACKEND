<?php
require_once __DIR__ . "/session.php";
// SI S'ACCEDEIX PER GET  REDIRIGEIX
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
    exit;
}

if (!empty($_COOKIE['rememberme'])) {
    try {
        (new UsuariService())->esborrarRememberMe($_COOKIE['rememberme']);
    } catch (Exception $e) {
        error_log($e->getMessage());
    }
    esborrarCookie('rememberme');
}

logout();   // Tancar sessio

// Redirigir 
header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/login.php");
exit;

