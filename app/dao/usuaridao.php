<?php
/* ============================================================
   USUARIDAO
   Tot el que toca la taula "usuari" (i "remember_token").
   - Totes les consultes amb prepare + bindValue (seguretat contra
     injecció SQL i tipus correctes: INT per a ids, STR per a text).
   - El DAO només llegeix i escriu a la BD: les regles (validar,
     comprovar permisos...) van al service.
   ============================================================ */
class UsuariDAO
{
    // Connexió a la BD (la rep des del service)
    private PDO  $PDO;

    public function __construct(PDO $pdo)
    {
        $this->PDO = $pdo;
    }


    /* ==================== USUARIS ==================== */

    // CREAR USUARI NORMAL → retorna l'id nou
    // $pass ja ha d'arribar xifrada (password_hash al service)
    public  function createUser(
        string $nom,
        string $cognom,
        string $email,
        string $pass
    ): int {

        // Consulta amb marcadors (:nom, :cognom... ) en lloc de les dades es per introduir els parametres de la funcio.
        $consulta = $this->PDO->prepare(
            "INSERT INTO usuari (nom, cognom,email,password) VALUES (:nom, :cognom,:email,:pass)"
        );

        // Omplim cada marcador amb el seu valor i el seu tipus
        $consulta->bindValue(':nom', $nom, PDO::PARAM_STR);
        $consulta->bindValue(':cognom', $cognom, PDO::PARAM_STR);
        $consulta->bindValue(':email', $email, PDO::PARAM_STR);
        $consulta->bindValue(':pass', $pass, PDO::PARAM_STR);

        // Ara sí: s'envia tot a MySQL
        $consulta->execute();

        // Retorna  Id autoincremental de la fila que acabem d'inserir
        return (int) $this->PDO->lastInsertId();
    }

    // BUSCAR USUARI PER EMAIL: Usuari o null si no existeix
    // (es fa servir al login)
    public function getUser(string $email): ?Usuari
    {
        $consulta = $this->PDO->prepare(
            "SELECT * FROM  usuari  WHERE email = :email"
        );

        $consulta->bindValue(':email', $email, PDO::PARAM_STR);
        $consulta->execute();

        // fetch retorna la fila o false el retornara amb una array dintre de altre array  amb ?: null convertim el false en null
        $usuari = $consulta->fetch(PDO::FETCH_ASSOC) ?: null;

        return $usuari !== null ? $this->toUsuari($usuari) : null;
    }



    // BUSCAR USUARI PER ID : Usuari o null
    public function getUserById(int $id): ?Usuari{
        $consulta = $this->PDO->prepare("SELECT * FROM usuari WHERE id_usuari = :id");
        $consulta->bindValue(':id', $id, PDO::PARAM_INT);
        $consulta->execute();

        $fila = $consulta->fetch(PDO::FETCH_ASSOC);
        return $fila ? $this->toUsuari($fila) : null;
    }

    // ACTUALITZAR NOM, COGNOM I CORREU (perfil)
    public function updateDades(int $id, string $nom, string $cognom, string $email): void
    {
        $consulta = $this->PDO->prepare(
            "UPDATE usuari SET nom = :nom, cognom = :cognom, email = :email
             WHERE id_usuari = :id"
        );
        $consulta->bindValue(':nom', $nom, PDO::PARAM_STR);
        $consulta->bindValue(':cognom', $cognom, PDO::PARAM_STR);
        $consulta->bindValue(':email', $email, PDO::PARAM_STR);
        $consulta->bindValue(':id', $id, PDO::PARAM_INT);
        $consulta->execute();
    }

    // ACTUALITZAR LA CONTRASENYA (el $hash ja arriba xifrat)
    public function updatePassword(int $id, string $hash): void
    {
        $consulta = $this->PDO->prepare("UPDATE usuari SET password = :pass WHERE id_usuari = :id");
        $consulta->bindValue(':pass', $hash, PDO::PARAM_STR);
        $consulta->bindValue(':id', $id, PDO::PARAM_INT);
        $consulta->execute();
    }


    /* ==================== LOGIN SOCIAL (GitHub / Google) ==================== */

    // CREAR USUARI SOCIAL (sense contrasenya) : retorna l'id nou
    // password = NULL perquè entra amb GitHub/Google, no amb contrasenya
    public function createSocialUser(string $nom, string $cognom, string $email, string $proveidor): int{
        $consulta = $this->PDO->prepare(
            "INSERT INTO usuari (nom, cognom, email, password, social_provider)
             VALUES (:nom, :cognom, :email, NULL, :proveidor)"
        );
        $consulta->bindValue(':nom', $nom, PDO::PARAM_STR);
        $consulta->bindValue(':cognom', $cognom, PDO::PARAM_STR);
        $consulta->bindValue(':email', $email, PDO::PARAM_STR);
        $consulta->bindValue(':proveidor', $proveidor, PDO::PARAM_STR);
        $consulta->execute();

        return (int) $this->PDO->lastInsertId();
    }

    // PROVEÏDOR SOCIAL ('github', 'google') o null si és un usuari normal
    // (al login: si és social, no pot entrar amb contrasenya)
    //COMPROVAR EL USUARI SOCIAL 
    public function getSocialProvider(string $email): ?string
    {
        $consulta = $this->PDO->prepare("SELECT social_provider FROM usuari WHERE email = :email");
        $consulta->bindValue(':email', $email, PDO::PARAM_STR);
        $consulta->execute();

        // fetchColumn retorna el valor de la primera columna (o false)
        $valor = $consulta->fetchColumn();
          // si $valor és true  : $valor, si no : null
        return $valor ? $valor : null;  
        }


    /* ==================== RECORDA'M (remember_token) ==================== */
    // A la BD MAI es guarda el token, només el seu hash (sha256).
    // Si roben la BD, amb el hash no poden entrar.

    // GUARDAR UN TOKEN NOU (amb la data de caducitat)
    public function setRememberMeToken(int $idUser, string $token, string $expira): void
    {
        $c = $this->PDO->prepare("INSERT INTO remember_token (user_id, token_hash, expires_at) VALUES (:id, :hash, :expira)");
        $c->bindValue(':id', $idUser, PDO::PARAM_INT);
        $c->bindValue(':hash', hash('sha256', $token), PDO::PARAM_STR);
        $c->bindValue(':expira', $expira, PDO::PARAM_STR);   // data en text: 'Y-m-d H:i:s'
        $c->execute();
    }

    // TOKEN DE LA COOKIE : id de l'usuari, o null si no existeix o ha caducat
    public function getUserIdByRememberMeToken(string $token): ?int
    {
        $c = $this->PDO->prepare("SELECT user_id FROM remember_token WHERE token_hash = :hash AND expires_at > NOW()");
        $c->bindValue(':hash', hash('sha256', $token), PDO::PARAM_STR);
        $c->execute();
        $id = $c->fetchColumn();
        return $id !== false ? (int) $id : null;
    }

    // ESBORRAR EL TOKEN D'AQUEST DISPOSITIU (logout)
    public function deleteRememberMeToken(string $token): void{
        $c = $this->PDO->prepare("DELETE FROM remember_token WHERE token_hash = :hash");
        $c->bindValue(':hash', hash('sha256', $token), PDO::PARAM_STR);
        $c->execute();
    }

    // ESBORRAR TOTS ELS TOKENS DE L'USUARI (canvi de contrasenya)
    public function deleteRememberMeTokensByUserId(int $idUser): void
    {
        $c = $this->PDO->prepare("DELETE FROM remember_token WHERE user_id = :id");
        $c->bindValue(':id', $idUser, PDO::PARAM_INT);
        $c->execute();
    }


    /* ==================== ADMIN ==================== */

    // ÉS ADMIN? : true / false (columna admin: 1 = sí, 0 = no)
    public function isAdmin(int $id): bool
    {
        $c = $this->PDO->prepare("SELECT admin FROM usuari WHERE id_usuari = :id");
        $c->bindValue(':id', $id, PDO::PARAM_INT);
        $c->execute();
        return (int) $c->fetchColumn() === 1;
    }

    // TOTS ELS USUARIS (sense la contrasenya, perquè surten cap al navegador)
    public function getAllUsers(): array
    {
        $c = $this->PDO->query("SELECT id_usuari, nom, cognom, email, admin FROM usuari ORDER BY id_usuari");
        return $c->fetchAll(PDO::FETCH_ASSOC);
    }

    // ESBORRAR UN USUARI → true si l'ha esborrat, false si no existia
    // (els seus documents i tokens s'esborren sols gràcies a ON DELETE CASCADE)
    public function deleteUser(int $id): bool
    {
        $c = $this->PDO->prepare("DELETE FROM usuari WHERE id_usuari = :id");
        $c->bindValue(':id', $id, PDO::PARAM_INT);
        $c->execute();
        // rowCount = quantes files ha esborrat
        return $c->rowCount() > 0;
    }


    // CONVERTIR UNA FILA DE LA BD EN UN OBJECTE Usuari
    // (privada: només la fa servir aquest DAO)
    private function toUsuari(array $fila): Usuari
    {
        return new Usuari(
            (int) $fila['id_usuari'],
            $fila['nom'],
            $fila['cognom'] ?? '',        // per si GitHub no dona cognom
            $fila['email'],
            $fila['password'] ?? ''       // NULL als usuaris de GitHub/Google
        );
    }
}

