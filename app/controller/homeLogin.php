<?php
require __DIR__ . "/../service/UsuariService.php";
require __DIR__ . "/session.php";
require __DIR__ . "/../service/DocService.php";
require __DIR__ . "/cookies.php";
startSession();
if (!isset($_SESSION['id_user'])) {
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/registrarUsuari.php");
    exit;
}else{








try{
$service = new UsuariService();
$doc = new docService();

/// AIXO ES PER MIRAR SI HA  INICIAR SESSIO SI ESTA BUIT REDIRIGIR LOGIN 
$usuari = $service->getUseremail($_SESSION['email']);


//limits de la paginacio 
$numeros = [5, 10, 50];
$perDefecte = 5;

// MIRA SI TE UN ATIBRBUT A LA URL I SI EN EL URL HI HA UN NUMERO QUE SURTEN EN LA LLISTA
if (isset($_GET["limit"]) && in_array((int)$_GET["limit"], $numeros)) {
    $quantitatPagina = (int)$_GET["limit"];
    crearCookie("pagina", $quantitatPagina);
} elseif (isset($_COOKIE["pagina"]) && in_array((int)$_COOKIE["pagina"], $numeros)) {

    $quantitatPagina = (int)$_COOKIE["pagina"];  // preferencia guardada
} else {
    $quantitatPagina = $perDefecte;
}



//MAX y min : Devuelven numero mas  mmmayor o pequeños 
//Calcular el maxim  de pagines de la paginacio
$nPages = max(1, (int)ceil($doc->getcountDoc() / $quantitatPagina));

//NUMERO DE LA PAGINACIO PER DEFECTE SERA 1 
$npage  = (int)($_GET["numPag"] ?? 1);

//Pagina actual
$npage  = $npage > 0 &&  $npage <= $nPages ?  $npage : 1  ; 

//Indiquem quants salts ha de fer 
$salt   = ($npage - 1) * $quantitatPagina;


//Aixo seria com per donar el numero de salts que hauria de fer
$nperdefecte = ($npage - 1) *  $quantitatPagina;


$docs = $doc->perPagina($quantitatPagina,$salt,$_SESSION["id_user"]);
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