<?php
class docDAO
{
    private PDO  $PDO;
    public function __construct(PDO $pdo)
    {
        $this->PDO = $pdo;
    }


    public function createDoc(Document $doc): int
    {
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


    function getDocById(int $idDoc, int $idUsuari): ?Document
    {
        $stmt = $this->PDO->prepare(
            "SELECT * FROM document WHERE id_document = :id AND id_usuari = :usuari"
        );
        $stmt->execute([':id' => $idDoc, ':usuari' => $idUsuari]);

        $Doc =  $stmt->fetch(PDO::FETCH_ASSOC);
        return $Doc ? $this->toDocument($Doc) : null;      // Document o null

    }


    public function getAllDocByUser(int $idUsuari): ?array
    {
        $stmt = $this->PDO->prepare(
            "SELECT * FROM document WHERE id_usuari = :usuari"
        );
        $stmt->execute([':usuari' => $idUsuari]);

        $files = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (empty($files)) {
            return null;      // no hay documents
        }
        $docs = [];
        foreach ($files as $fila) {
            $docs[] = $this->toDocument($fila);
        }
        return $docs;  
    }

    public function insertContingut(string $titol, string $txt, int $id_user, int $id_doc): void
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




 public   function numeroTotal(int $id_user): int
    {

        //CONSULTA CON PREPARED STATMENT 
        $consulta = $this->PDO->prepare(
            "SELECT  COUNT(*) FROM document WHERE id_usuari = :id"
        );

        //ejecutar consulta devuelve un booleano
        $consulta->execute(['id'=>$id_user]);
        //RETORNARA UN STRING EL PASARE EN UN INT
        return (int) $consulta->fetchColumn();
    }

   public function postPerpage(int $limit, int $salt, int $id_user): ?array
    {


        //CONSULTA CON PREPARED STATMENT 
        $consulta = $this->PDO->prepare(
            "SELECT * FROM document WHERE id_usuari = :user  ORDER BY titol ASC LIMIT :salt , :limitar "
        );

        // AGAFAR ELS PARAMETRES DE LA CONSULTA I ESPECIFICAR EL TIPUS ABANS DE EXECUTAR LA CONSULTAPER OFFSET I LIMIT 
        $consulta->bindValue(':limitar', $limit, PDO::PARAM_INT);
        $consulta->bindValue(':salt', $salt, PDO::PARAM_INT);
        $consulta->bindValue(':user', $id_user, PDO::PARAM_INT);
        // SI POSO EXECUTE PAREMETRES IGNORARAR BINDVALUE
        $consulta->execute();
        $files = $consulta->fetchAll(PDO::FETCH_ASSOC);

        if (empty($files)) {
            return null;
        }

        $docs = [];
        foreach ($files as $fila) {
            $docs[] = $this->toDocument($fila);
        }
        return $docs;
    }


public function deleteDoc(int $idDoc, int $idUsuari): bool
{
    $consulta = $this->PDO->prepare(
        "DELETE FROM document WHERE id_document = :id AND id_usuari = :usuari"
    );
    $consulta->execute([':id' => $idDoc, ':usuari' => $idUsuari]);

    return $consulta->rowCount() > 0;
}

    private function toDocument(array $fila): Document
    {
        return new Document(
            (int) $fila['id_document'],
            $fila['titol'] ?? '',
            $fila['contingut'] ?? '',
            (int) $fila['id_usuari'],
            $fila['id_carpeta'] !== null ? (int) $fila['id_carpeta'] : null,
            $fila['data_creacio'] ?? null,
            $fila['fecha_modificacion'] ?? null
        );
    }
}
