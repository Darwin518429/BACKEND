<?php
require_once  __DIR__ . "/session.php";
require_once __DIR__ . "/../service/DocService.php";
require_once __DIR__ . "/cookies.php";
require_once __DIR__ . "/../../config/ordre.php";
require_once __DIR__ . "/../service/UsuariService.php";
startSession();

if (!isset($_SESSION['id_user'])) {
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/registrarUsuari.php");
    exit;
}else{
$esAdmin = isset($_SESSION['id_user'])
    && (new UsuariService())->esAdmin($_SESSION['id_user']);

try{

$doc = new docService();



// AIXO ES PER MIRAR SI HA  INICIAR SESSIO SI ESTA BUIT REDIRIGIR LOGIN 

    if (isset($_GET['search'])) {
        $cerca = $_GET['search'];
        crearCookie('paraulaCercada',$cerca);
    } else {
        $cerca = "";
    }

//limits de la paginacio 
$numeros = [5, 10, 50];
$perDefecte = 5;

// MIRA SI TE UN ATIBRBUT A LA URL I SI EN EL URL HI HA UN NUMERO QUE SURTEN EN LA LLISTA
// Llista de valors permesos com a text (la URL i la cookie sempre són text)
$permesos = array_map('strval', $numeros);   // [5, 10, 50] → ['5', '10', '50']


    $ordresKey = array_keys(ORDRES);
    if (isset($_GET['ordre']) && in_array($_GET['ordre'],$ordresKey )) {
        $ordreSelect = $_GET['ordre'];
        crearCookie('ordrePreferit', $_GET['ordre']);
    } else {
        $ordreSelect = llegirCookie('ordrePreferit', ORDRES, "recent");
    }

// L'usuari n'ha triat un a la URL i és vàlid  es guarda
if (isset($_GET['limit']) && in_array($_GET['limit'], $permesos, true)) {
    $quantitatPagina = (int) $_GET['limit'];
    crearCookie('pagina', $_GET['limit']);

// Si no, la preferència guardada (llegirCookie l'esborra si està manipulada)
} else {
    $quantitatPagina = (int) llegirCookie('pagina', $permesos, (string) $perDefecte);
}


//MAX y min : Devuelven numero mas  mmmayor o pequeños
 
//Calcular el maxim  de pagines de la paginacio
$nPages = max(1, (int)ceil($doc->getcountDoc($_SESSION["id_user"],$cerca) / $quantitatPagina));

//NUMERO DE LA PAGINACIO PER DEFECTE SERA 1 
$npage  = (int)($_GET["numPag"] ?? 1);

//Pagina actual
$npage  = $npage > 0 &&  $npage <= $nPages ?  $npage : 1  ; 

//Indiquem quants salts ha de fer 
$salt   = ($npage - 1) * $quantitatPagina;


//Aixo seria com per donar el numero de salts que hauria de fer
$nperdefecte = ($npage - 1) *  $quantitatPagina;


$docs = $doc->perPagina($quantitatPagina,$salt,$_SESSION["id_user"],$ordreSelect,$cerca);
}
catch(Exception $e){
    error_log($e->getMessage());          // el detalle va al log
    $error  = "No s'han pogut carregar els documents";
    $docs   = [];                         // la vista no se rompe
    $nPages = 1;
    $npage  = 1;
}




$nomUser = $_SESSION['nom'];
include __DIR__ . '/../view/pagines/home.php';
}
?>