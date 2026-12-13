<?php
// LOGIN AMB GITHUB (HybridAuth)
require_once __DIR__ . '/../../../vendor/autoload.php';    // carrega les classes de HybridAuth
require_once __DIR__ . '/../../../config/env.php';         // les teves claus
require_once __DIR__ . '/../social_auth_common.php';       // la lògica comuna (pas 6)

$config = [
    // On GitHub tornarà l'usuari: AQUEST mateix fitxer (igual que a GitHub)
    'callback' => 'http://localhost/Practicas/Backend/pt04_Darwin_Biag/app/controller/oauth/github.php',
    'keys'     => [
        'id'     => GITHUB_CLIENT_ID,
        'secret' => GITHUB_CLIENT_SECRET,
    ],
];

// Crear l'objecte de la classe GitHub (ja ve amb HybridAuth) i fer el login
$github = new Hybridauth\Provider\GitHub($config);
autenticarSocial($github, 'github');
?>