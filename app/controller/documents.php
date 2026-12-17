<?php
require_once __DIR__ . "/session.php";
require_once __DIR__ . "/../service/DocService.php";
require_once __DIR__ . "/../../config/notificacions.php";;
//TANCAR SESSIO
$idUser = getSessionUserId();
if (isset($_GET['timeout'])) {
    $errors['general'] = "La sessió ha caducat per inactivitat. Torna a iniciar sessió.";
}
if ($idUser === null) {
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/Login.php");
    exit;
}

$idDoc = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$idDoc) {
    guardarMissatge('error', "El document no existeix");
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/index.php");
    exit;
}

try {
$missatge = llegirMissatge('correcte');
$avis     = llegirMissatge('avis');
$error    = llegirMissatge('error');

$idDoc   = (int)($_GET["id"] ?? 0);
$service = new docService();
    // 2. DESAR
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn-desar'])) {
        $titol     = trim($_POST['nom'] ?? '');
        $privat= $privat = isset($_POST['public']) ? 0 : 1;   // marcat (públic) → 0 · desmarcat (privat) → 1
        $contingut = $_POST['textEdit'] ?? '';
        // NETEJAR I LIMPIAR EL CONTINGUT --> TREURE LES TAGS I ESCRIURE NOMES EL CONTINGUT 
        $contingut = strip_tags($contingut, '<b><strong><i><em><u><ul><ol><li><p><br><div>');
        //SINTAXIS PER REEMPLAÇAR preg_replace(patrón, reemplazo, texto): buscar un patrón (regex) y reemplazar.
        // str_replace(buscar, reemplazar, texto): buscar y reemplazar un texto exacto
        
        // 1. PROTEGIR: les alineacions es canvien per una marca
        $contingut = str_replace('<div style="text-align: center;">', '[CENTRE]', $contingut);
        $contingut = str_replace('<div style="text-align: right;">',  '[DRETA]',  $contingut);
        $contingut = str_replace('<div style="text-align: left;">',   '[ESQUERRA]', $contingut);

        // 2. NETEJAR: treure tots els atributs
        $contingut = preg_replace('/<(\w+)\b[^>]*>/', '<$1>', $contingut);
        
        // 3. RESTAURAR: les marques tornen a ser alineacions netes
        $contingut = str_replace('[CENTRE]',   '<div style="text-align:center">', $contingut);
        $contingut = str_replace('[DRETA]',    '<div style="text-align:right">',  $contingut);
        $contingut = str_replace('[ESQUERRA]', '<div style="text-align:left">',   $contingut);

        $service->insertContent($titol, $contingut, $idUser, $idDoc,$privat);
        guardarMissatge("correcte","Contingut guardat");
        header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/documents.php?id=" . $idDoc);
        exit;
    }
    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn-esborrar'])){

    $service->esborrarDoc($idDoc, $idUser);
    guardarMissatge("avis","Document esborrat");

    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
    exit;
    }



    
    
   $doc = $service->getDocumentid($idDoc, $idUser);
} catch (PDOException $e) {
    error_log($e->getMessage());
    $_SESSION['error'] = "Hi ha hagut un problema. Torna-ho a provar més tard.";
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
    exit;
} catch (Exception $e) {
    error_log($e->getMessage());
    $_SESSION['error'] = $e->getMessage();
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
    exit;
}


include __DIR__ . "/../view/pagines/docs.php";
