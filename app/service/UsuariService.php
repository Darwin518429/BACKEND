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


    public function passVerify(string $correu, string $pass): Usuari
    {
        // NOU: els usuaris de GitHub no poden entrar amb contrasenya
        $proveidor = $this->usuariDAO->getSocialProvider($correu);
        if ($proveidor !== null) {
            // ucfirst  la primera lletrea el posa mayuscula 
            throw new Exception("Has d'iniciar sessió amb " . ucfirst($proveidor) . ".");
        }

        $usuari = $this->usuariDAO->getUser($correu);

        if ($usuari === null || !password_verify($pass, $usuari->getPassword())) {
            throw new Exception("Email o contrasenya incorrectes");
        }

        $usuari->setPassword('');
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

        // LOGIN SOCIAL: si l'usuari existeix, entra; si és nou, es crea
    public function loginSocial(string $email, string $nom, string $cognom, string $proveidor): Usuari
    {
        $usuari = $this->usuariDAO->getUser($email);

        // És nou  es crea sense contrasenya
        if ($usuari === null) {
            $id = $this->usuariDAO->createSocialUser($nom, $cognom, $email, $proveidor);
            return $this->getUserById($id);
        }

        // Ja existeix: ha d'haver-se registrat amb AQUEST proveïdor
        $proveidorGuardat = $this->usuariDAO->getSocialProvider($email);

        if ($proveidorGuardat === null) {
            throw new Exception("Aquest correu ja està registrat. Inicia sessió amb la contrasenya.");
        }
        if ($proveidorGuardat !== $proveidor) {
            throw new Exception("Has d'iniciar sessió amb " . ucfirst($proveidorGuardat) . ".");
        }

        $usuari->setPassword('');
        return $usuari;
    }

    // SABER SI UN USUARI ÉS SOCIAL (per amagar "Canviar contrasenya" al perfil)
    public function getSocialProvider(string $email): ?string
    {
        return $this->usuariDAO->getSocialProvider($email);
    }

// TOKENS 

public function crearRememberMe(int $idUser): string
{
    //EL TOKEN EL GNEEREM 
    $token  = bin2hex(random_bytes(32));
    $expira = date('Y-m-d H:i:s', time() + 30 * 24 * 60 * 60);
    $this->usuariDAO->setRememberMeToken($idUser, $token, $expira); //INSERTAR EL HAS H
    return $token;
}

public function usuariPerRememberMe(string $token): ?Usuari
{
    $id = $this->usuariDAO->getUserIdByRememberMeToken($token);
    return $id !== null ? $this->usuariDAO->getUserById($id) : null;
}

public function esborrarRememberMe(string $token): void
{
    $this->usuariDAO->deleteRememberMeToken($token);
}

public function esborrarTotsRememberMe(int $idUser): void
{
    $this->usuariDAO->deleteRememberMeTokensByUserId($idUser);
}


// ÉS ADMIN?
public function esAdmin(int $id): bool
{
    return $this->usuariDAO->isAdmin($id);
}

// LLISTA DE TOTS ELS USUARIS
public function llistarUsuaris(): array
{
    return $this->usuariDAO->getAllUsers();
}

// ESBORRAR UN USUARI (amb comprovacions)
public function esborrarUsuari(int $idAdmin, int $idEsborrar): void
{
    if ($idEsborrar <= 0) {
        throw new Exception("Usuari no vàlid");
    }
    if ($idAdmin === $idEsborrar) {
        throw new Exception("No et pots esborrar a tu mateix");
    }
    if (!$this->usuariDAO->deleteUser($idEsborrar)) {
        throw new Exception("L'usuari no existeix");
    }
}


}
?>