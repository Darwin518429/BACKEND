<?php


// Quin error: el que diu Apache, o el de la URL (per provar), o 404
$codi = (int) ($_SERVER['REDIRECT_STATUS'] ?? $_GET['codi'] ?? 404);

// Textos de cada error
$errorsConeguts = [
    403 => [
        'titol' => 'Accés denegat',
        'text'  => "No tens permís per veure aquesta pàgina.",
    ],
    404 => [
        'titol' => 'Pàgina no trobada',
        'text'  => "La pàgina que busques no existeix o s'ha mogut.",
    ],
    500 => [
        'titol' => 'Error del servidor',
        'text'  => "Alguna cosa ha fallat. Torna-ho a provar d'aquí a una estona.",
    ],
];

// Si és un codi que no tenim, mostrem el de 404
if (!isset($errorsConeguts[$codi])) {
    $codi = 404;
}

$titol = $errorsConeguts[$codi]['titol'];
$text  = $errorsConeguts[$codi]['text'];

// Que el navegador rebi el codi d'error correcte (no un 200 "tot bé")
http_response_code($codi);

include __DIR__ . "/../view/pagines/error.php";
