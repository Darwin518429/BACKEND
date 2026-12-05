<?php
require_once __DIR__ . "/session.php";
// SI S'ACCEDEIX PER GET  REDIRIGEIX
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
    exit;
}

logout();   // Tancar sessio

// Redirigir 
header("Location: http://localhost/Practicas/Backend/pt04_Darwin_Biag/app/controller/login.php");
exit;