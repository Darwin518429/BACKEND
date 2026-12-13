<?php
require_once  __DIR__ . "/app/controller/session.php";
require_once __DIR__ . "/app/service/DocService.php";
require_once __DIR__ . "/app/controller/cookies.php";



// Només per saber quin header mostrar
$logejat = getSessionUserId() !== null;

$error = null;

// Si venim de veure.php amb un document que no existeix o és privat
if (isset($_GET['error'])) {
    $error = "Aquest document no està disponible.";
}

try {
    $docService = new docService();
    $publics = $docService->llistarPublics();

} catch (PDOException $e) {
    error_log($e->getMessage());
    $publics = [];
    $error = "Ara mateix no es poden carregar els documents.";
}

include __DIR__ . "/app/view/pagines/homePublic.php";
?>