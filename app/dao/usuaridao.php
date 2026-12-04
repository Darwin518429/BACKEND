<?php
class UsuariDAO
{
    private PDO  $PDO;
    public function __construct(PDO $pdo)
    {
        $this->PDO = $pdo;
    }


    function createUser(
        string $nom,
        string $cognom,
        string $email,
        string $pass
    ):int {


        //CREAR LA CONSULTA  CON PREPARED STATMENT 
        $consulta = $this->PDO->prepare(
            "INSERT INTO usuari (nom, cognom,email,password,data_registre) VALUES (:nom, :cognom,:email,:pass,:temps)"
        );

        //ejecutar consulta 
        $timestamp = time();
         $consulta->execute([
            'nom' => $nom,
            'cognom' => $cognom,
            'email' => $email,
            'pass' => $pass,
            'temps' => $timestamp
        ]);
        //RETORNA ID INCREMENTAL
         return (int) $this->PDO->lastInsertId();
    }

function getUser(string $email){
        $consulta = $this->PDO->prepare(
            "SELECT * FROM  usuari  WHERE email = :email"
        );

    $consulta->execute(['email' => $email]);
        
    
    return  $consulta->fetch(PDO::FETCH_ASSOC) ?: null;

    }


    
}
