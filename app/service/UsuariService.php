<?php
require_once __DIR__ . "/../dao/usuaridao.php";
require_once __DIR__ . "/../model/Entity/UsuariModel.php";
require_once __DIR__ . "/../../config/db-connection.php";
class UsuariService{

private UsuariDAO $usuariDAO;

public function __construct() {
        $this->usuariDAO = new UsuariDAO(Connection::createConn());
}

function registrarUsuari(Usuari $u):int {
//SABER SI EXISTEIX EL USUARI AMB EL MATEIX CORREU

    //MIRAR SI EXISTEIX 
    if ($this->usuariDAO->getUser($u->getEmail()) !== null) {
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

function getUseremail(string $email ):Usuari{
    $usuari = $this->usuariDAO->getuser($email);

    if ($usuari === null ) {throw new Exception("Error no s'ha pogut completar el process");}
   //ESBORRAR LA PASSWORD
   $usuari->setPassword(''); 
    return $usuari;
}


function passVerify( string $correu, string $pass):Usuari{
    $usuari = $this->usuariDAO->getUser($correu);

    if ($usuari === null || !password_verify($pass, $usuari->getPassword())) {
        throw new Exception("Error no s'ha pogut completar el process");
    }

    $usuari->setPassword('');   // fuera el hash
    return $usuari;                
}


// OBTENIR L'USUARI PER ID (sense la contrasenya)
    public function getUserById(int $id): Usuari
    {
        $usuari = $this->usuariDAO->getUserById($id);

        if ($usuari === null) {
            throw new Exception("L'usuari no existeix");
        }

        $usuari->setPassword('');
        return $usuari;
    }

    // CANVIAR NOM, COGNOM I CORREU
    public function actualitzarDades(int $id, string $nom, string $cognom, string $email): void
    {
        // El correu no pot ser d'un ALTRE usuari
        $existent = $this->usuariDAO->getUser($email);
        if ($existent !== null && $existent->getIdUsuari() !== $id) {
            throw new Exception("Aquest correu ja està en ús");
        }

        $this->usuariDAO->updateDades($id, $nom, $cognom, $email);
    }

    // CANVIAR LA CONTRASENYA
    public function canviarContrasenya(int $id, string $actual, string $nova): void
    {
        $usuari = $this->usuariDAO->getUserById($id);

        if ($usuari === null || !password_verify($actual, $usuari->getPassword())) {
            throw new Exception("La contrasenya actual no és correcta");
        }

        $hash = password_hash($nova, PASSWORD_DEFAULT);
        $this->usuariDAO->updatePassword($id, $hash);
    }
}
?>