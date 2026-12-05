<?php
require_once __DIR__ . "/../service/UsuariService.php";
require_once __DIR__ . "/../model/Entity/UsuariModel.php";
require_once __DIR__ . "/session.php";
//COMPROVAR SI EL BOTON SUBMIT I SI ES POST 

if (isset($_POST['btn-enviar']) && ($_SERVER['REQUEST_METHOD'] === 'POST')) {
$Service = new UsuariService();

    $correu = $_POST['emailLog'] ?? '';
    $pass = $_POST['passLog'] ?? '';

    $errors = [];

 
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
            $User = $Service->getUseremail($correu);
               //CONTRASENYA COMPROVAR  
            if ($Service->passVerify($correu,$pass)){
                startSession();
                startSessionByUserId($User['id_usuari'],$User['nom'],$User['email']);
                  
            header("Location: http://localhost/Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
            exit;
            };

          
        } catch (Exception $e) {
            $errors["general"] = $e->getMessage();
        }
    }
} 


function comprovarBuit(String $text, String $missatge, array &$Error)
{
    if (empty(trim($text))) {
        $Error[] = $missatge;
    }
}


function nomCog(String $text,  String $missatge, array &$Error)
{
    $patron = '/^[a-zA-Z]{3,15}$/';

    if (!empty(trim($text)) && !preg_match($patron, $text)) {
        $Error[] = $missatge;
    }
}




include __DIR__ . "/../view/pagines/logIn.php";
