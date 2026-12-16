<?php
require_once __DIR__ . "/session.php";
require_once __DIR__ . "/../service/DocService.php";
require_once __DIR__ . "/cookies.php";
require_once __DIR__ . "/../../config/ordre.php";
require_once __DIR__ . "/../../config/notificacions.php";
// CANVI: afegit missatges.php (sense això llegirMissatge() no existeix → error fatal)
// CANVI: eliminat el require de UsuariService.php (ja el carrega session.php)


// CANVI: startSession() + isset($_SESSION['id_user']) → getSessionUserId()
//        Així també funcionen el TIMEOUT i el "Recorda'm" al home
$idUser = getSessionUserId();

if ($idUser === null) {
    // CANVI: abans portava a registrarUsuari.php; si no ha iniciat sessió, va al LOGIN
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/Login.php");
    exit;
}

$missatge = llegirMissatge('correcte');
$avis     = llegirMissatge('avis');
$error    = llegirMissatge('error');

// Els controladors que encara fan servir $_SESSION['error'] directament
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

$esAdmin = esAdminSegur($idUser);


// CANVI: la cerca, la quantitat i l'ordre van ABANS del try.
//        No toquen la BD, i així, si la BD falla, la vista té igualment
//        $numeros, $quantitatPagina, $ordreSelect i $cerca (sense warnings)

// ── CERCA ──
// CANVI: eliminada la cookie 'paraulaCercada' (la cerca ja viatja per la URL)
// CANVI: afegit is_string (si algú posa ?search[]=x arriba un array) i trim
$cerca = '';
if (isset($_GET['search']) && is_string($_GET['search'])) {
    $cerca = trim($_GET['search']);
}

// ── QUANTITAT PER PÀGINA (URL > cookie > per defecte) ──
$numeros    = [5, 10, 50];
$perDefecte = 5;
// Llista de valors permesos com a text (la URL i la cookie sempre són text)
$permesos = array_map('strval', $numeros);   // [5, 10, 50] → ['5', '10', '50']

if (isset($_GET['limit']) && in_array($_GET['limit'], $permesos, true)) {
    $quantitatPagina = (int) $_GET['limit'];
    crearCookie('pagina', $_GET['limit']);
} else {
    // La preferència guardada (llegirCookie l'esborra si està manipulada)
    $quantitatPagina = (int) llegirCookie('pagina', $permesos, (string) $perDefecte);
}

// ── ORDRE (URL > cookie > per defecte) ──
$ordresKey = array_keys(ORDRES);   // ['recent', 'antic', 'az', 'za']

// CANVI: afegit true a in_array (comparació estricta, com al limit)
if (isset($_GET['ordre']) && in_array($_GET['ordre'], $ordresKey, true)) {
    $ordreSelect = $_GET['ordre'];
    crearCookie('ordrePreferit', $_GET['ordre']);
} else {
    // CANVI: ORDRES → $ordresKey (amb ORDRES comparava amb els TEXTOS "Més recents"...
    //        i la cookie de l'ordre s'esborrava sempre)
    $ordreSelect = llegirCookie('ordrePreferit', $ordresKey, "recent");
}


// ── DOCUMENTS (aquí sí que es toca la BD → dins del try) ──
try {
    $doc = new docService();

    // Total de pàgines (mínim 1), comptant només els documents de la cerca
    $nPages = max(1, (int) ceil($doc->getcountDoc($idUser, $cerca) / $quantitatPagina));

    // Pàgina actual: la de la URL si és vàlida; si no, la 1
    $npage = (int) ($_GET["numPag"] ?? 1);
    $npage = ($npage > 0 && $npage <= $nPages) ? $npage : 1;

    // Quants documents se salta (OFFSET)
    $salt = ($npage - 1) * $quantitatPagina;

    // CANVI: eliminat $nperdefecte (era igual que $salt i no es feia servir)

    $docs = $doc->perPagina($quantitatPagina, $salt, $idUser, $ordreSelect, $cerca);

// CANVI: el catch de PDOException va PRIMER. Abans anava després del d'Exception,
//        i com que PDOException és un tipus d'Exception, no s'hi arribava mai:
//        l'usuari veia el missatge tècnic de MySQL ("SQLSTATE[HY000]...")
} catch (PDOException $e) {
    error_log($e->getMessage());          // el detall va al log
    $error  = "No s'han pogut carregar els documents";
    $docs   = [];                         // la vista no es trenca
    $nPages = 1;
    $npage  = 1;

} catch (Exception $e) {
    // Errors del service (missatges pensats per a l'usuari)
    $error  = $e->getMessage();
    $docs   = [];
    $nPages = 1;
    $npage  = 1;
    // CANVI: eliminats $quantitatPagina = 1 i $cerca = "" del catch
    //        (ara es creen abans del try i ja tenen el valor bo)
}

$nomUser = $_SESSION['nom'];
include __DIR__ . '/../view/pagines/home.php';