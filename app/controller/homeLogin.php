<?php
require __DIR__ . "/../service/UsuariService.php";
require __DIR__ . "/session.php";
startSession();
if (!isset($_SESSION['email'])) {
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/registrarUsuari.php");
    exit;
}else{



try{

$service = new UsuariService();

$usuari = $service->getUseremail($_SESSION['email']);
if ($usuari === null) {
    logout();
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/Login.php");
    exit;
}

}
catch(Exception $e){
header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/Login.php");
    exit;
}





$nomUser = $_SESSION['nom'];
include __DIR__ . '/../view/pagines/home.php';
}
?>