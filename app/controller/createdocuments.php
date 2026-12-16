<?php 
require_once __DIR__ . "/session.php";
require_once __DIR__ . "/../service/DocService.php";
require_once __DIR__ . "/../model/Entity/DocumentModel.php";
$idUser = getSessionUserId();

if ($idUser === null) {
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/Login.php");
    exit;
}

$titol = $_POST['nomDoc'] ?? '';

try{
$doc = new Document(null, $titol, '', $idUser);
$service = new docService();
$idDoc = $service->crearDocument($doc);
// CADA COP QUE ES CREA EL USUARI EL REDIRIGIM PER ID DOC 
guardarMissatge("correcte","S'ha creat correctament el document ");
header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/documents.php?id=" . $idDoc);
exit;

}

catch(Exception $e){
guardarMissatge("error","Existeix el document");
header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
exit;
}

?>