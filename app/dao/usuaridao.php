<?php
class UsuariDAO
{
    private PDO  $PDO;
    public function __construct(PDO $pdo)
    {
        $this->PDO = $pdo;
    }


    public  function createUser(
        string $nom,
        string $cognom,
        string $email,
        string $pass
    ): int {


        //CREAR LA CONSULTA  CON PREPARED STATMENT 
        $consulta = $this->PDO->prepare(
            "INSERT INTO usuari (nom, cognom,email,password) VALUES (:nom, :cognom,:email,:pass)"
        );

        //executar la  consulta 
        $consulta->execute([
            'nom' => $nom,
            'cognom' => $cognom,
            'email' => $email,
            'pass' => $pass,
        ]);
        //RETORNA ID INCREMENTAL (COM NOMES INSERTEM UNA FILA ENS RETORNARA EL PRIMER)
        return (int) $this->PDO->lastInsertId();
    }
    // RETIRNAR USUARI O NULL
    public function getUser(string $email): ?Usuari
    {
        $consulta = $this->PDO->prepare(
            "SELECT * FROM  usuari  WHERE email = :email"
        );

        $consulta->execute(['email' => $email]);

        $usuari = $consulta->fetch(PDO::FETCH_ASSOC) ?: null;

        return $usuari !== null ? $this->toUsuari($usuari) : null;
    }


    private function toUsuari(array $fila): Usuari
    {
        return new Usuari(
            (int) $fila['id_usuari'],
            $fila['nom'],
            $fila['cognom'] ?? '',        // per si GitHub no dona cognom
            $fila['email'],
            $fila['password'] ?? ''       //  NULL als usuaris de GitHub
        );
    }

    // USUARI PER ID (o null)
    public function getUserById(int $id): ?Usuari
    {
        $consulta = $this->PDO->prepare("SELECT * FROM usuari WHERE id_usuari = :id");
        $consulta->execute([':id' => $id]);

        $fila = $consulta->fetch(PDO::FETCH_ASSOC);
        return $fila ? $this->toUsuari($fila) : null;
    }

    // ACTUALITZAR NOM, COGNOM I CORREU
    public function updateDades(int $id, string $nom, string $cognom, string $email): void
    {
        $consulta = $this->PDO->prepare(
            "UPDATE usuari SET nom = :nom, cognom = :cognom, email = :email
             WHERE id_usuari = :id"
        );
        $consulta->execute([
            ':nom'    => $nom,
            ':cognom' => $cognom,
            ':email'  => $email,
            ':id'     => $id,
        ]);
    }

    // ACTUALITZAR LA CONTRASENYA (ja xifrada)
    public function updatePassword(int $id, string $hash): void
    {
        $consulta = $this->PDO->prepare("UPDATE usuari SET password = :pass WHERE id_usuari = :id");
        $consulta->execute([':pass' => $hash, ':id' => $id]);
    }

        // CREAR USUARI SOCIAL (sense contrasenya) → retorna l'id nou
    public function createSocialUser(string $nom, string $cognom, string $email, string $proveidor): int
    {
        $consulta = $this->PDO->prepare(
            "INSERT INTO usuari (nom, cognom, email, password, social_provider)
             VALUES (:nom, :cognom, :email, NULL, :proveidor)"
        );
        $consulta->execute([
            ':nom'       => $nom,
            ':cognom'    => $cognom,
            ':email'     => $email,
            ':proveidor' => $proveidor,
        ]);

        return (int) $this->PDO->lastInsertId();
    }

    // PROVEÏDOR SOCIAL ('github'...) o null si és un usuari normal
    public function getSocialProvider(string $email): ?string
    {
        $consulta = $this->PDO->prepare("SELECT social_provider FROM usuari WHERE email = :email");
        $consulta->execute([':email' => $email]);

        $valor = $consulta->fetchColumn();
        return $valor ?: null;
    }

    //TOKENS REMEMBER
public function setRememberMeToken(int $idUser, string $token, string $expira): void
{
    $c = $this->PDO->prepare("INSERT INTO remember_token (user_id, token_hash, expires_at) VALUES (:id, :hash, :expira)");
    $c->execute([':id' => $idUser, ':hash' => hash('sha256', $token), ':expira' => $expira]);
}

public function getUserIdByRememberMeToken(string $token): ?int
{
    $c = $this->PDO->prepare("SELECT user_id FROM remember_token WHERE token_hash = :hash AND expires_at > NOW()");
    $c->execute([':hash' => hash('sha256', $token)]);
    $id = $c->fetchColumn();
    return $id !== false ? (int) $id : null;
}

public function deleteRememberMeToken(string $token): void
{
    $c = $this->PDO->prepare("DELETE FROM remember_token WHERE token_hash = :hash");
    $c->execute([':hash' => hash('sha256', $token)]);
}

public function deleteRememberMeTokensByUserId(int $idUser): void
{
    $c = $this->PDO->prepare("DELETE FROM remember_token WHERE user_id = :id");
    $c->execute([':id' => $idUser]);
}

// ÉS ADMIN? (true / false)
public function isAdmin(int $id): bool{
    $c = $this->PDO->prepare("SELECT admin FROM usuari WHERE id_usuari = :id");
    $c->bindValue(':id', $id, PDO::PARAM_INT);
    $c->execute();
    return (int) $c->fetchColumn() === 1;
}

// TOTS ELS USUARIS (sense la contrasenya)
public function getAllUsers(): array
{
    $c = $this->PDO->query("SELECT id_usuari, nom, cognom, email, admin FROM usuari ORDER BY id_usuari");
    return $c->fetchAll(PDO::FETCH_ASSOC);
}

// ESBORRAR UN USUARI (true si l'ha esborrat)
public function deleteUser(int $id): bool
{
    $c = $this->PDO->prepare("DELETE FROM usuari WHERE id_usuari = :id");
    $c->bindValue(':id', $id, PDO::PARAM_INT);
    $c->execute();
    return $c->rowCount() > 0;
}
}
