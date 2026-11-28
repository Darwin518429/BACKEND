<?php
require __DIR__ . "/../dao/usuaridao.php";
require __DIR__ . "/../model/Entity/UsuariModel.php";
require __DIR__ . "/../../config/db-connection.php";
class UsuariService{

private UsuariDAO $usuariDAO;

public function __construct() {
        $this->usuariDAO = new UsuariDAO(Connection::createConn());
}

function registrarUsuari(Usuari $u) {
//SABER SI EXISTEIX EL USUARI AMB EL MATEIX CORREU

$usuari = $this->usuariDAO->getuser($u->getEmail()) ?? null;

    if ($usuari != null && $u->getEmail() === $usuari["email"] ) {
        throw new Exception("Error no s'ha pogut completar el registre.");
    }


    $pass = password_hash($u->getPassword(), PASSWORD_DEFAULT);

   return $this->usuariDAO->createUser(
        $u->getNom(),
        $u->getCognom(),
        $u->getEmail(),
        $pass 
    );
    
}



function getUseremail(string $email ){
    $usuari = $this->usuariDAO->getuser($email);

    if ($usuari === null ) {throw new Exception("Error no s'ha pogut completar el process");}

    return $usuari;
}

function passVerify( string $correu, string $pass){
 $usuari = $this->usuariDAO->getuser($correu);
if ($usuari === null ) {throw new Exception("Error sobre la contrasenya");}

 // VERIFICAR CONTRASENYA
 return password_verify($pass, $usuari["password"]) ? true : throw new Exception("Error en la contrasenya");  
}

}
?>