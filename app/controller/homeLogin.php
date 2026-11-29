<?php
require __DIR__ . "/../service/UsuariService.php";
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: http://localhost/Practicas/Backend/pt04_Darwin_Biag/app/view/pagines/signIn.php");
    exit;
}else{

$service = new UsuariService();

$usuari = $service->getUseremail($_SESSION['email']);

if ($usuari === null) {
    session_destroy();
    header("Location:  http://localhost/Practicas/Backend/pt04_Darwin_Biag/app/view/pagines/signIn.php");
    exit;
}



$nomUser = $_SESSION['nom'];
include __DIR__ . '/../view/pagines/home.php';
}
?>