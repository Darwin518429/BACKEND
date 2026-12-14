<?php
require_once __DIR__ . "/../service/UsuariService.php";
require_once __DIR__ . "/../model/Entity/UsuariModel.php";
require_once __DIR__ . "/session.php";
require_once __DIR__ . "/input-common.php";
//COMPROVAR SI EL BOTON SUBMIT I SI ES POST 

if (getSessionUserId() !== null) {
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
    exit;
}

if (isset($_POST['btn-enviar']) && ($_SERVER['REQUEST_METHOD'] === 'POST')) {

    $correu = netejarEmail($_POST['mail'] ?? '');
    $nom    = trim($_POST['nom'] ?? '');
    $cognom = trim($_POST['cognom'] ?? '');
    $pass   = $_POST['pass'] ?? '';
    $pass2  = $_POST['pass_2'] ?? '';

    $errors = [];

    // NOM
    comprovarNom($nom, $errors, "nom");

    // COGNOM
    comprovarNom($nom, $errors, "cognom");


    // EMAIL
    comprovarEmail($correu, $errors, "mail");
    // CONTRASENYA
    comprovarPassword($pass, $errors, "pass");

    // PASS_2
    comprovarIguals($pass, $pass2, $errors, "pass_2");

    // Mostrar errors o processar
    if (empty($errors)) {

        try {
            $Service = new UsuariService();
            $Usuari = new Usuari(0, $nom, $cognom, $correu, $pass);

            $Usuarid = $Service->registrarUsuari($Usuari);
            startSession();
            startSessionByUserId($Usuarid, $nom, $correu);


            header("Location: http://localhost/Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
            exit;
        } catch (PDOException $e) {
            // Error de la BD: el detall al log, a l'usuari un missatge genèric
            error_log($e->getMessage());
            $errors["general"] = "Ara mateix no es pot iniciar sessió. Torna-ho a provar més tard.";
        } catch (Exception $e) {
            $errors['general'] = $e->getMessage();
        }
    }
}

include __DIR__ . "/../view/pagines/signup.php";
