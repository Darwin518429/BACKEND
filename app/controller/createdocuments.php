<?php 
require_once __DIR__ . "/session.php";
require_once __DIR__ . "/../service/DocService.php";
require_once __DIR__ . "/../model/Entity/DocumentModel.php";
$idUser = getSessionUserId();
if (isset($_GET['timeout'])) {
    $errors['general'] = "La sessió ha caducat per inactivitat. Torna a iniciar sessió.";
}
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
header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/documents.php?id=" . $idDoc);
exit;

}

catch(Exception $e){
header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
exit;
}





?>