<?php
/*
   USUARISERVICE

   Les REGLES dels usuaris: valida les dades abans de cridar
   el DAO i llança Exception si alguna cosa no és vàlida.
   El controlador captura l'Exception i mostra el missatge.

   Mai retornem la contrasenya cap enfora: abans de retornar
   un Usuari fem setPassword('').
*/
require_once __DIR__ . "/../dao/usuaridao.php";
require_once __DIR__ . "/../model/Entity/UsuariModel.php";
require_once __DIR__ . "/../../config/db-connection.php";

class UsuariService
{
    private UsuariDAO $usuariDAO;

    public function __construct(){
        $this->usuariDAO = new UsuariDAO(Connection::createConn());
    }


    /*  REGISTRE I LOGIN */

    // REGISTRAR UN USUARI NOU → retorna l'id nou
    public function registrarUsuari(Usuari $u): int{
        // Si ja hi ha un usuari amb aquest correu, no es pot registrar
        // (missatge general per no dir si el correu existeix o no)
        if ($this->usuariDAO->getUser($u->getEmail()) !== null) {
            throw new Exception("No s'ha pogut completar el registre.");
        }

        // Xifrem la contrasenya abans de guardar-la
        $hash = password_hash($u->getPassword(), PASSWORD_DEFAULT);

        return $this->usuariDAO->createUser(
            $u->getNom(),
            $u->getCognom(),
            $u->getEmail(),
            $hash
        );
    }

    // LOGIN: comprova el correu i la contrasenya → Usuari (sense contrasenya)
    public function passVerify(string $correu, string $pass): Usuari{
        // Els usuaris de GitHub/Google no tenen contrasenya: han d'entrar pel seu botó
        $proveidor = $this->usuariDAO->getSocialProvider($correu);
        if ($proveidor !== null) {
            // ucfirst: posa la primera lletra en majúscula (github → Github)
            throw new Exception("Has d'iniciar sessió amb " . ucfirst($proveidor) . ".");
        }

        $usuari = $this->usuariDAO->getUser($correu);

        // Mateix missatge si no existeix o si la contrasenya és incorrecta
        // (així no es pot saber quins correus estan registrats)
        if ($usuari === null) {
            throw new Exception("Email o contrasenya incorrectes");
        }
        if (!password_verify($pass, $usuari->getPassword())) {
            throw new Exception("Email o contrasenya incorrectes");
        }

        $usuari->setPassword('');
        return $usuari;
    }


    /*  OBTENIR USUARIS */

    // USUARI PER CORREU : Usuari (sense contrasenya)
    public function getUseremail(string $email): Usuari
    {
        $usuari = $this->usuariDAO->getUser($email);

        if ($usuari === null) {
            throw new Exception("No s'ha pogut completar el procés");
        }

        $usuari->setPassword('');
        return $usuari;
    }

    // USUARI PER ID : Usuari (sense contrasenya)
    public function getUserById(int $id): Usuari
    {
        $usuari = $this->usuariDAO->getUserById($id);

        if ($usuari === null) {
            throw new Exception("L'usuari no existeix");
        }

        $usuari->setPassword('');
        return $usuari;
    }


    /*  PERFIL  */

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

    // CANVIAR LA CONTRASENYA (cal saber l'actual)
    public function canviarContrasenya(int $id, string $actual, string $nova): void
    {
        $usuari = $this->usuariDAO->getUserById($id);

        if ($usuari === null) {
            throw new Exception("L'usuari no existeix");
        }
        if (!password_verify($actual, $usuari->getPassword())) {
            throw new Exception("La contrasenya actual no és correcta");
        }

        $hash = password_hash($nova, PASSWORD_DEFAULT);
        $this->usuariDAO->updatePassword($id, $hash);
    }


    /* LOGIN SOCIAL (GitHub / Google)  */

    // Si l'usuari no existeix, es crea. Si ja existeix, entra.
    public function loginSocial(string $email, string $nom, string $cognom, string $proveidor): Usuari
    {
        $usuari = $this->usuariDAO->getUser($email);

        // És nou → el creem sense contrasenya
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

    // PROVEÏDOR SOCIAL d'un usuari ('github', 'google') o null si és normal
    // (al perfil, per amagar "Canviar contrasenya" als usuaris socials)
    public function getSocialProvider(string $email): ?string
    {
        return $this->usuariDAO->getSocialProvider($email);
    }


    /*  RECORDA'M*/

    // CREAR UN TOKEN NOU → retorna el token (per guardar-lo a la cookie)
    // A la BD només es guarda el seu hash (ho fa el DAO)
    public function crearRememberMe(int $idUser): string
    {
        $token  = bin2hex(random_bytes(32));                        // 64 caràcters aleatoris
        $expira = date('Y-m-d H:i:s', time() + 30 * 24 * 60 * 60); // d'aquí a 30 dies

        $this->usuariDAO->setRememberMeToken($idUser, $token, $expira);
        return $token;
    }

    // TOKEN DE LA COOKIE → Usuari, o null si el token no és vàlid o ha caducat
    public function usuariPerRememberMe(string $token): ?Usuari
    {
        $id = $this->usuariDAO->getUserIdByRememberMeToken($token);

        if ($id === null) {
            return null;
        }

        $usuari = $this->usuariDAO->getUserById($id);
        if ($usuari === null) {
            return null;
        }

        $usuari->setPassword('');
        return $usuari;
    }

    // ESBORRAR EL TOKEN D'AQUEST DISPOSITIU (logout)
    public function esborrarRememberMe(string $token): void
    {
        $this->usuariDAO->deleteRememberMeToken($token);
    }

    // ESBORRAR TOTS ELS TOKENS DE L'USUARI (canvi de contrasenya)
    public function esborrarTotsRememberMe(int $idUser): void
    {
        $this->usuariDAO->deleteRememberMeTokensByUserId($idUser);
    }


    /*  ADMIN */

    // ÉS ADMIN?
    public function esAdmin(int $id): bool
    {
        return $this->usuariDAO->isAdmin($id);
    }

    // LLISTA DE TOTS ELS USUARIS (sense contrasenyes)
    public function llistarUsuaris(): array
    {
        return $this->usuariDAO->getAllUsers();
    }

    // ESBORRAR UN USUARI (només ho pot fer un admin)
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