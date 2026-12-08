<?php
require_once __DIR__ . "/session.php";
require_once __DIR__ . "/../service/DocService.php";

// 1. SESSIÓ
$idUser = getSessionUserId();
if ($idUser === null) {
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/Login.php");
    exit;
}

$idDoc   = (int)($_GET["id"] ?? 0);
$service = new docService();

// 2. DESAR (si s'ha premut el botó)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn-desar'])) {
    $titol     = trim($_POST['nom'] ?? '');
    $contingut = $_POST['textEdit'] ?? '';

    try {
        $service->insertContent($titol, $contingut, $idUser, $idDoc);
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }

    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/documents.php?id=" . $idDoc);
    exit;
}

// 3. CARREGAR EL DOCUMENT
try {
    $doc = $service->getDocumentid($idDoc, $idUser);
} catch (Exception $e) {
    error_log($e->getMessage());
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
    exit;
}

// Missatge d'error del desat (si n'hi ha)
$error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);

include __DIR__ . "/../view/pagines/docs.php";