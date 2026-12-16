<?php
require_once __DIR__ . "/session.php";
require_once __DIR__ . "/../service/DocService.php";

// Pàgina pública: NO demana sessió (només per saber quin header mostrar)
$logejat = getSessionUserId() !== null;

$index = "/Practicas/Backend/pt04_Darwin_Biag/index.php";
$idDoc = (int)($_GET['id'] ?? 0);

try {
    $avis     = llegirMissatge('avis');
    $error    = llegirMissatge('error');
    $docService = new docService();
    $doc = $docService->getDocumentPublic($idDoc);   // només si és públic

} catch (PDOException $e) {
    error_log($e->getMessage());
    header("Location: $index?error=1");
    exit;
} catch (Exception $e) {
    // No existeix o és privat
    header("Location: $index?error=1");
    exit;
}

include __DIR__ . "/../view/pagines/veure.php";
