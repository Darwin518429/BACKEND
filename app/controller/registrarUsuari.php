<?php
require_once __DIR__ . "/../service/UsuariService.php";
require_once __DIR__ . "/../model/Entity/UsuariModel.php";
require_once __DIR__ . "/session.php";
require_once __DIR__ . "/input-common.php";
require_once __DIR__ . "/../../config/notificacions.php";

// Si ja ha iniciat sessió → al home
if (getSessionUserId() !== null) {
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
    exit;
}

// CANVI: les variables es creen AL PRINCIPI (abans $errors només existia dins del POST
//        i $error no existia si no hi havia cap error)
$errors = [];


// Error que ve d'una REDIRECCIÓ (p. ex. el registre social ha fallat)
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

// Només si s'ha enviat el formulari (POST + botó)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn-enviar'])) {

    $correu = netejarEmail($_POST['mail'] ?? '');
    $nom    = trim($_POST['nom'] ?? '');
    $cognom = trim($_POST['cognom'] ?? '');
    $pass   = $_POST['pass'] ?? '';
    $pass2  = $_POST['pass_2'] ?? '';

    // CANVI: eliminat el "$errors = [];" d'aquí (ara està a dalt)

    // NOM
    comprovarNom($nom, $errors, "nom");

    // COGNOM
    // CANVI: abans comprovava $nom dues vegades; ara comprova $cognom
    comprovarNom($cognom, $errors, "cognom");

    // EMAIL
    comprovarEmail($correu, $errors, "mail");

    // CONTRASENYA
    comprovarPassword($pass, $errors, "pass");

    // REPETIR CONTRASENYA
    comprovarIguals($pass, $pass2, $errors, "pass_2");

    // Si tots els camps són correctes → registrar
    if (empty($errors)) {

        try {
            // CANVI: $Service, $Usuari i $Usuarid → minúscula (les variables en PHP van en minúscula)
            $service = new UsuariService();
            $usuari  = new Usuari(0, $nom, $cognom, $correu, $pass);

            $idUsuari = $service->registrarUsuari($usuari);

            // CANVI: eliminat startSession(); (startSessionByUserId ja la crida per dins)
            startSessionByUserId($idUsuari, $nom, $correu);

            header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
            exit;

        } catch (PDOException $e) {
            // Error de la BD: el detall al log, a l'usuari un missatge genèric
            error_log($e->getMessage());
            // CANVI: el missatge deia "iniciar sessió"; aquí és el registre
            $error = "Ara mateix no es pot completar el registre. Torna-ho a provar més tard.";

        } catch (Exception $e) {
            // Errors del service (p. ex. correu ja registrat)
            $error = $e->getMessage();
        }
    }
}

// CANVI: "signup.php" → "Signup.php" (el nom real de l'arxiu; a Windows funciona igual,
//        però en un servidor Linux sense la majúscula no el trobaria)
include __DIR__ . "/../view/pagines/Signup.php";