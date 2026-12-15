<?php
require_once __DIR__ . "/app/controller/session.php";
require_once __DIR__ . "/app/service/DocService.php";
require_once __DIR__ . "/app/controller/cookies.php";
require __DIR__ . "/config/ordre.php";
// ← CANVI 1: NO es demana sessió, només mirem si n'hi ha (per al header)
$logejat = getSessionUserId() !== null;
$error   = isset($_GET['error']) ? "Aquest document no està disponible." : null;

try {
    $doc = new docService();

    // IGUAL QUE AL HOME: quantitat per pàgina (URL > cookie > per defecte) ──
    $numeros    = [5, 10, 50];
    $perDefecte = 5;
    //PASAR A ARRAY
    $permesos   = array_map('strval', $numeros);
    
    //OBTINDRE ERRORS
    $ordresKey = array_keys(ORDRES);

    if (isset($_GET['search'])) {
        $cerca = $_GET['search'];
        crearCookie('paraulaCercada',$cerca);
    } else {
        $cerca = "";
    }

    if (isset($_GET['ordre']) && in_array($_GET['ordre'],$ordresKey )) {
        $ordreSelect = $_GET['ordre'];
        crearCookie('ordrePreferit', $_GET['ordre']);
    } else {
        $ordreSelect = llegirCookie('ordrePreferit', ORDRES, "recent");
    }

    if (isset($_GET['limit']) && in_array($_GET['limit'], $permesos, true)) {
        $quantitatPagina = (int) $_GET['limit'];
        crearCookie('pagina', $_GET['limit']);
    } else {
        $quantitatPagina = (int) llegirCookie('pagina', $permesos, (string) $perDefecte);
    }

    //  CANVI 2: comptar els documents PÚBLICS (no els de l'usuari)
    $nPages = $doc->totalPaginesPublics($quantitatPagina,$cerca);

    // IGUAL QUE AL HOME: pàgina actual ──
    $npage = (int)($_GET["numPag"] ?? 1);
    $npage = $npage > 0 && $npage <= $nPages ? $npage : 1;

    //  CANVI 3: els documents PÚBLICS d'aquesta pàgina
    $publics = $doc->llistarPublicsPagina($npage, $quantitatPagina,$ordreSelect,$cerca);

} catch (Exception $e) {
    error_log($e->getMessage());
    $error   = "No s'han pogut carregar els documents";
    $publics = [];
    $nPages  = 1;
    $npage   = 1;
}

include __DIR__ . "/app/view/pagines/homePublic.php";