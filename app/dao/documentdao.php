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
            "INSERT INTO document (titol, contingut, id_usuari)
             VALUES (:titol, :contingut, :id_usuari)"
        );
        $stmt->execute([
            ':titol'      => $doc->getTitol(),
            ':contingut'  => $doc->getContingut(),
            ':id_usuari'  => $doc->getIdUsuari(),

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

    public function insertContingut(string $titol, string $txt, int $id_user, int $id_doc, int $privat): void
    {
        $stmt = $this->PDO->prepare(
            "UPDATE document
         SET titol = :titol, contingut = :contingut,privat = :visio
         WHERE id_document = :id AND id_usuari = :usuari"
        );

        $stmt->execute([
            ':titol'     => $titol,
            ':contingut' => $txt,
            ':usuari'    => $id_user,
            ':id'        => $id_doc,
            ':visio'     => $privat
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

public function getPublicDocById(int $idDoc): ?Document{
        $stmt = $this->PDO->prepare(
            "SELECT * FROM document WHERE id_document = :id AND privat = 0"
        );
        $stmt->execute([':id' => $idDoc]);

        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        return $fila ? $this->toDocument($fila) : null;
    }


/**
 * Tots els documents públics amb les dades del seu autor
 * @return array  Cada element: ['doc' => Document, 'autor' => array]
 */
public function getPublicDocs(): array
{
    $stmt = $this->PDO->prepare(
        "SELECT d.*, u.nom, u.cognom, u.email
         FROM document d
        INNER  JOIN usuari u ON u.id_usuari = d.id_usuari
         WHERE d.privat = 0
         ORDER BY d.fecha_modificacion DESC"
    );
    $stmt->execute();

    $resultat = [];
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $fila) {
        $resultat[] = [
            'doc'   => $this->toDocument($fila),
            'autor' => [
                'nom'    => $fila['nom'],
                'cognom' => $fila['cognom'],
                'email'  => $fila['email'],
            ],
        ];
    }
    return $resultat;
}


  private function toDocument(array $fila): Document
{
    return new Document(
        (int) $fila['id_document'],          // 1. id
        $fila['titol'] ?? '',                // 2. títol
        $fila['contingut'] ?? '',            // 3. contingut
        (int) $fila['id_usuari'],            // 4. id usuari
        $fila['data_creacio'] ?? null,       // 5. data creació
        $fila['fecha_modificacion'] ?? null, // 6. data modificació
        (bool) $fila['privat']               // 7. privat
    );
}

// ─── Dins de la classe docDAO (substitueix el getPublicDocs que tenies) ───

    /**
     * Documents públics d'una pàgina, amb les dades de l'autor
     * @return array  Cada element: ['doc' => Document, 'autor' => array]
     */
    public function getPublicsDocs(int $limit, int $salt): array{
        $stmt = $this->PDO->prepare(
            "SELECT d.*, u.nom, u.cognom
             FROM document d
             INNER JOIN usuari u ON u.id_usuari = d.id_usuari
             WHERE d.privat = 0
             ORDER BY d.fecha_modificacion DESC
             LIMIT :limitar OFFSET :salt"
        );
        $stmt->bindValue(':limitar', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':salt', $salt, PDO::PARAM_INT);
        $stmt->execute();

        $resultat = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $resultat[] = [
                'doc'   => $this->toDocument($fila),
                'autor' => ['nom' => $fila['nom'], 'cognom' => $fila['cognom']],
            ];
        }
        return $resultat;
    }

    // QUANTS documents públics hi ha (per calcular les pàgines)
    public function countPublicDocs(): int
    {
        $stmt = $this->PDO->prepare("SELECT COUNT(*) FROM document WHERE privat = 0");
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

}
