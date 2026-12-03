<?php
require_once __DIR__ . "/../service/UsuariService.php";
require_once __DIR__ . "/../model/Entity/UsuariModel.php";
//COMPROVAR SI EL BOTON SUBMIT I SI ES POST 

if (isset($_POST['btn-enviar']) && ($_SERVER['REQUEST_METHOD'] === 'POST')) {
$Service = new UsuariService();

    $correu = $_POST['emailLog'] ?? '';
    $pass = $_POST['passLog'] ?? '';

    $errors = [];

    // Camp obligatori email 
    comprovarBuit($correu, "Es obligatori posar el correu", $errors);

    // Validar email si no te el format s'executa la condicional 
    if (!filter_var($correu, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'email no és vàlid.";
    }

    //CONTRASENYA

    comprovarBuit($pass, "Es obligatori posar la contrasenya ", $errors);

 
    // Mostrar errors o processar
    if (empty($errors)) {
    
        try {
            $passUser = $Service->getUseremail($correu);
               //CONTRASENYA COMPROVAR  
            if ($Service->passVerify($correu,$pass)){
                  if (session_status() === PHP_SESSION_NONE){
                    session_start();

                  }
                  $_SESSION['id_user']= $passUser['id_usuari'];
                  $_SESSION['nom'] = $passUser['nom'];
                  $_SESSION['email'] = $passUser['email'];
            header("Location: http://localhost/Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
            exit;
            };

          
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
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
