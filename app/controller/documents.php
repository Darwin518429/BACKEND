<?php
require_once __DIR__ . "/session.php";
require_once __DIR__ . "/../service/DocService.php";
try{
$service = new docService();
$id_Doc = $_GET["id"] ?? "";
startSession();
$doc = $service->getDocumentid($id_Doc,$_SESSION["id_user"]);
$titol = $doc["titol"] ?? "";
$idUser = $_SESSION["id_user"];
$idDoc= $_GET["id"];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn-desar'])) {
    $titol     = trim($_POST['nom'] ?? '');
    $contingut = $_POST['textEdit'] ?? '';

    $service->insertContent($titol, $contingut, $idUser, $idDoc);

    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/documents.php?id=" . $idDoc);
    exit;
}
}

catch(Exception $e){

}


include_once __DIR__ . "/../view/pagines/docs.php"
?>