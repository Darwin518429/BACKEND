<?php
class docDAO
{
    private PDO  $PDO;
    public function __construct(PDO $pdo)
    {
        $this->PDO = $pdo;
    }


    public function createDoc(Document $doc): int{
        /*id_document	titol	contingut	id_usuari	id_carpeta	data_creacio	fecha_modificacion*/
        
        $stmt = $this->PDO->prepare(
            "INSERT INTO document (titol, contingut, id_usuari, id_carpeta)
             VALUES (:titol, :contingut, :id_usuari, :id_carpeta)"
        );
        $stmt->execute([
            ':titol'      => $doc->getTitol(),
            ':contingut'  => $doc->getContingut(),
            ':id_usuari'  => $doc->getIdUsuari(),
            ':id_carpeta' => $doc->getIdCarpeta(),
        ]);

        return (int) $this->PDO->lastInsertId();
    }


     function getDocById(int $idDoc, int $idUsuari): ?array{
        $stmt = $this->PDO->prepare(
            "SELECT * FROM document WHERE id_document = :id AND id_usuari = :usuari"
        );
        $stmt->execute([':id' => $idDoc, ':usuari' => $idUsuari]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }


public function getAllDocByUser(int $idUsuari){
            $stmt = $this->PDO->prepare(
            "SELECT * FROM document WHERE id_usuari = :usuari"
        );
        $stmt->execute([':usuari' => $idUsuari]);
        // RETORNARA UA BIDIMENSIONAL CADA RRAY ES ASOSSIATIU
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
}

public function insertContingut(string $titol, string $txt, int $id_user, int $id_doc)
{
    $stmt = $this->PDO->prepare(
        "UPDATE document
         SET titol = :titol, contingut = :contingut
         WHERE id_document = :id AND id_usuari = :usuari"
    );

    $stmt->execute([
        ':titol'     => $titol,
        ':contingut' => $txt,
        ':usuari'    => $id_user,
        ':id'        => $id_doc,
    ]);

   // return $stmt->rowCount() > 0;
}




function numeroTotal():int{

//CONSULTA CON PREPARED STATMENT 
    $consulta = $this->PDO->prepare(
        "SELECT  COUNT(*) FROM document"
    );
   
//ejecutar consulta devuelve un booleano
$consulta->execute();
//RETORNAR DIRECTAMENT EL VLAOR 
return $consulta->fetchColumn();
}

function postPerpage(int $limit,int $salt,int $id_user){

try{   
//CONSULTA CON PREPARED STATMENT 
    $consulta = $this->PDO->prepare(
        "SELECT * FROM document WHERE id_usuari = :user  ORDER BY titol ASC LIMIT :salt , :limitar "
    );
    
  // AGAFAR ELS PARAMETRES DE LA CONSULTA I ESPECIFICAR EL TIPUS ABANS DE EXECUTAR LA CONSULTA
$consulta->bindValue(':limitar', $limit, PDO::PARAM_INT);
$consulta->bindValue(':salt', $salt, PDO::PARAM_INT);
$consulta->bindValue(':user', $id_user, PDO::PARAM_INT);
$consulta->execute();

return $consulta->fetchAll(PDO::FETCH_ASSOC);
}

//Exepcion
catch(PDOException $e ){
echo "<script>console.log({$e})</script>";
return [];
}


}
}