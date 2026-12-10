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
            $fila['cognom'],
            $fila['email'],
            $fila['password']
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
}
