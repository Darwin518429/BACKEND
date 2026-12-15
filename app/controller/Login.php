<?php
require_once __DIR__ . "/../service/UsuariService.php";
require_once __DIR__ . "/session.php";
require_once __DIR__ . "/input-common.php";
require_once __DIR__ . "/../../config/env.php";   // ← NOU

if (getSessionUserId() !== null) {
    header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
    exit;
}
if (isset($_SESSION['error'])) {
    $errors['general'] = $_SESSION['error'];
    unset($_SESSION['error']);
}

$errors = [];

if (isset($_GET['timeout'])) {
    $errors['general'] = "La sessió ha caducat per inactivitat. Torna a iniciar sessió.";
}

//  NOU: a partir de 3 intents fallits, cal el captcha
$intents   = $_SESSION['loginTries'] ?? 0;
$calCaptcha = $intents >= 3;

if (isset($_POST['btn-enviar']) && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $correu = netejarEmail($_POST['emailLog'] ?? '');
    $pass   = $_POST['passLog'] ?? '';

    //  NOU: si toca captcha, es comprova PRIMER
    if ($calCaptcha && !isCaptchaValid($_POST['g-recaptcha-response'] ?? '')) {
        $errors['general'] = "Marca la casella «No sóc un robot».";
    }

    if (empty($errors)) {
        comprovarEmail($correu, $errors, 'mail');
        if ($pass === '') {
            $errors['pass'] = "Es obligatori posar la contrasenya";
        }
    }

    if (empty($errors)) {
        try {
            $Service = new UsuariService();
            $User = $Service->passVerify($correu, $pass);

            unset($_SESSION['loginTries']);   // ← NOU: tot correcte  es reinicia el comptador
            
            startSessionByUserId($User->getIdUsuari(), $User->getNom(), $User->getEmail());
            
            //Crear rememberme 
            if (isset($_POST['keep-session'])) {
            crearCookie('rememberme', $Service->crearRememberMe($User->getIdUsuari()));
            }
            header("Location: /Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors["general"] = "Ara mateix no es pot iniciar sessió. Torna-ho a provar més tard.";
        } catch (Exception $e) {
            $errors["general"] = $e->getMessage();
        }
    }

    //  NOU: si hi ha hagut qualsevol error, un intent fallit més
    if (!empty($errors)) {
        $_SESSION['loginTries'] = $intents + 1;
        $calCaptcha = $_SESSION['loginTries'] >= 3;
    }
}

include __DIR__ . "/../view/pagines/logIn.php";