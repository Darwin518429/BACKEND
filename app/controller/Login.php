<?php
require_once __DIR__ . "/../../config/path.php";

require_once  SERVICE_USUARI;
require_once  CTRL_SESSION;
require_once CTRL_INPUT_COMMON;
require_once  CONFIG_ENV; 
require_once CONFIG_NOTIFICACIONS;

if (getSessionUserId() !== null) {
    header("Location: " . URL_HOME);
    exit;
}
//ERRORS MOSTRAR PER NOTIFICACIONS 
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
// ERRORS PER MOSTRAR EN EL FORMULARI
$errors = [];
if (isset($_GET['timeout'])) {
    $avis = "La sessió ha caducat per inactivitat. Torna a iniciar sessió.";
}

// a partir de 3 intents fallits, cal el captcha
$intents   = $_SESSION['loginTries'] ?? 0;
$calCaptcha = $intents >= 3;

if (isset($_POST['btn-enviar']) && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $correu = netejarEmail($_POST['emailLog'] ?? '');
    $pass   = $_POST['passLog'] ?? '';

    //   si toca captcha, es comprova PRIMER
    if ($calCaptcha && !isCaptchaValid($_POST['g-recaptcha-response'] ?? '')) {
        $avis = "Marca la casella «No sóc un robot».";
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

            unset($_SESSION['loginTries']);   // tot correcte  es reinicia el comptador
            
            startSessionByUserId($User->getIdUsuari(), $User->getNom(), $User->getEmail());
            
            //Crear rememberme 
            if (isset($_POST['keep-session'])) {crearCookie('rememberme', $Service->crearRememberMe($User->getIdUsuari()));}
            guardarMissatge('correcte', "Inici de sessió correcte");
            header("Location: " . URL_HOME);
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "Ara mateix no es pot iniciar sessió. Torna-ho a provar més tard.";
        } catch (Exception $e) {
            error_log($e->getMessage());
            $error = "Ara mateix no es pot iniciar sessió. Torna-ho a provar més tard.";
        }
    }

    //  NOU: si hi ha hagut qualsevol error, un intent fallit més
    if (!empty($errors)) {
        $_SESSION['loginTries'] = $intents + 1;
        $calCaptcha = $_SESSION['loginTries'] >= 3;
    }
}

include VIEW_LOGIN;