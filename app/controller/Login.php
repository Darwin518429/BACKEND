<?php
require_once __DIR__ . "/../service/UsuariService.php";
require_once __DIR__ . "/../model/Entity/UsuariModel.php";
require_once __DIR__ . "/session.php";
//COMPROVAR SI EL BOTON SUBMIT I SI ES POST 

if (isset($_POST['btn-enviar']) && ($_SERVER['REQUEST_METHOD'] === 'POST')) {
  

    $correu = $_POST['emailLog'] ?? '';
    $pass = $_POST['passLog'] ?? '';

    $errors = [];
    //MIRAR SI NO HI HA timeout
    if (isset($_GET['timeout'])) {
    $errors['general'] = "La sessió ha caducat per inactivitat. Torna a iniciar sessió.";
}

    // EMAIL
    if (empty(trim($correu))) {
        $errors['mail'] = "Es obligatori posar el correu";
    } elseif (!filter_var($correu, FILTER_VALIDATE_EMAIL)) {
        $errors['mail'] = "L'email no és vàlid";
    }

    // CONTRASENYA
    if (empty($pass)) {
        $errors['pass'] = "Es obligatori posar la contrasenya";
    } elseif (strlen($pass) < 8) {
        $errors['pass'] = "Mínim 8 caràcters";
    }


    // Mostrar errors o processar
    if (empty($errors)) {

        try {
              $Service = new UsuariService();
            $User = $Service->passVerify($correu, $pass);
            //CONTRASENYA COMPROVAR  
            startSession();
            startSessionByUserId($User->getIdUsuari(), $User->getNom(), $User->getEmail());
            header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
            exit;
        } catch (PDOException $e) {
            // Error de la BD: el detall al log, a l'usuari un missatge genèric
            error_log($e->getMessage());
            $errors["general"] = "Ara mateix no es pot iniciar sessió. Torna-ho a provar més tard.";
        } catch (Exception $e) {
            $errors["general"] = $e->getMessage();
        }
    }
}

include __DIR__ . "/../view/pagines/logIn.php";
