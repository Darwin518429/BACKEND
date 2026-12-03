<?php
require_once __DIR__ . "/../service/UsuariService.php";
require_once __DIR__ . "/../model/Entity/UsuariModel.php";

//COMPROVAR SI EL BOTON SUBMIT I SI ES POST 

if (isset($_POST['btn-enviar']) && ($_SERVER['REQUEST_METHOD'] === 'POST')) {

    $correu = $_POST['mail'] ?? '';
    $nom = $_POST['nom'] ?? '' ;
    $cognom = $_POST['cognom'] ?? '';
    $pass = $_POST['pass'] ?? '';
    $pass2 = $_POST['pass_2'] ?? '';

    $errors = [];
// COMPROVAR SI ESTA BUIT
   
   comprovarBuit($nom,"Nom obligatori",$errors);
   nomCog($nom,"Error format incorrecte Minim 3 Lletres",$errors);
   comprovarBuit($cognom,"Cognom obligatori",$errors);
   nomCog($cognom,"Error format incorrecte Minim 3 Lletres",$errors);

    // Camp obligatori email 
   comprovarBuit($correu,"Es obligatori posar el correu",$errors);

    // Validar email si no te el format s'executa la condicional 
     if (!filter_var($correu, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'email no és vàlid.";
    }

    //CONTRASENYA
    comprovarBuit($pass,"Es obligatori posar el correu",$errors);

    //LONGITUD 
    if (strlen($pass) < 8) {$errors[] = "Politica de contrasenya longitud: 8 minim";}
    if($pass !== $pass2) $errors[] = "No son la mateixa contrasenya";
    
    // Mostrar errors o processar
    if (empty($errors)) {   
       // 
       try{
        $Service= new UsuariService();
        $Usuari = new Usuari(0,$nom,$cognom,$correu,$pass);

       $Usuarid = $Service->registrarUsuari($Usuari);
       // session_start();
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['id_user'] = $Usuarid;
        $_SESSION['nom'] = $nom;
        $_SESSION['cognom'] = $cognom;
        $_SESSION['correu'] = $correu;
        
        header("Location: http://localhost/Practicas/Backend/pt04_Darwin_Biag/app/view/pagines/home.php");
        exit;
       }
       
        catch(Exception $e ){
            $errors[] = $e->getMessage();  
        }
    } 
}

function comprovarBuit( String $text, String $missatge ,array &$Error){
      if (empty(trim($text))) {
        $Error[] = $missatge;
    }
}


function nomCog(String $text,  String $missatge, array &$Error,){
$patron = '/^[a-zA-Z]{3,15}$/';

if (!empty(trim($text)) &&!preg_match($patron, $text)) {
    $Error[] = $missatge;
} 
}




include __DIR__ . "/../view/pagines/signIn.php";