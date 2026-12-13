<?php
// LOGIN AMB GOOGLE (HybridAuth)
require_once __DIR__ . '/../../../vendor/autoload.php';
require_once __DIR__ . '/../../../config/env.php';
require_once __DIR__ . '/../social_auth_common.php';

$config = [
    // Igual que a Google, caràcter per caràcter
    'callback' => 'http://localhost/Practicas/Backend/pt04_Darwin_Biag/app/controller/oauth/google.php',
    'keys'     => [
        'id'     => GOOGLE_CLIENT_ID,
        'secret' => GOOGLE_CLIENT_SECRET,
    ],
];

$google = new Hybridauth\Provider\Google($config);
autenticarSocial($google, 'google');
?>