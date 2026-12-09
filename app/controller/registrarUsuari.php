<?php
require_once __DIR__ . "/../service/UsuariService.php";
require_once __DIR__ . "/../model/Entity/UsuariModel.php";
require_once __DIR__ . "/session.php";
//COMPROVAR SI EL BOTON SUBMIT I SI ES POST 

if (isset($_POST['btn-enviar']) && ($_SERVER['REQUEST_METHOD'] === 'POST')) {

    $correu = $_POST['mail'] ?? '';
    $nom = $_POST['nom'] ?? '' ;
    $cognom = $_POST['cognom'] ?? '';
    $pass = $_POST['pass'] ?? '';
    $pass2 = $_POST['pass_2'] ?? '';

    $errors = [];

    // NOM
if (empty(trim($nom))) {
    $errors['nom'] = "Nom obligatori";
} elseif (!preg_match('/^[a-zA-Z]{3,15}$/', $nom)) {
    $errors['nom'] = "Format incorrecte, mínim 3 lletres";
}

// COGNOM
if (empty(trim($cognom))) {
    $errors['cognom'] = "Cognom obligatori";
} elseif (!preg_match('/^[a-zA-Z]{3,15}$/', $cognom)) {
    $errors['cognom'] = "Format incorrecte, mínim 3 lletres";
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

// PASS_2
if ($pass !== $pass2) {
    $errors['pass_2'] = "No són la mateixa contrasenya";
}
    
    // Mostrar errors o processar
    if (empty($errors)) {   
       
       try{
        $Service= new UsuariService();
        $Usuari = new Usuari(0,$nom,$cognom,$correu,$pass);

       $Usuarid = $Service->registrarUsuari($Usuari);
        startSession();
        startSessionByUserId($Usuarid,$nom,$correu);
      
 
        header("Location: http://localhost/Practicas/Backend/pt04_Darwin_Biag/app/controller/homeLogin.php");
        exit;
       }
       catch (PDOException $e) {
        // Error de la BD: el detall al log, a l'usuari un missatge genèric
        error_log($e->getMessage());
        $errors["general"] = "Ara mateix no es pot iniciar sessió. Torna-ho a provar més tard.";
        }
        catch(Exception $e ){
           $errors['general'] = $e->getMessage();  
        }
        
    } 
}

include __DIR__ . "/../view/pagines/signup.php";