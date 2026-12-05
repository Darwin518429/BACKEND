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
}
