<?php
/* 
   DOCDAO
   Tot el que toca la taula "document".
   - Totes les consultes amb prepare + bindValue (seguretat contra
     injecció SQL i tipus correctes: INT per a ids/LIMIT, STR per a text).
   - El DAO només llegeix i escriu a la BD: les regles (validar,
     comprovar permisos...) van al service.
*/
class docDAO
{
    // Connexió a la BD (la rep des del service)
    private PDO  $PDO;

    public function __construct(PDO $pdo)
    {
        $this->PDO = $pdo;
    }


    /*  DOCUMENTS DE L'USUARI */

    // CREAR DOCUMENT  retorna l'id nou
    // (privat no es passa: a la BD és DEFAULT TRUE, neix privat)
    public function createDoc(Document $doc): int
    {
        $stmt = $this->PDO->prepare(
            "INSERT INTO document (titol, contingut, id_usuari)
             VALUES (:titol, :contingut, :id_usuari)"
        );
        $stmt->bindValue(':titol', $doc->getTitol(), PDO::PARAM_STR);
        $stmt->bindValue(':contingut', $doc->getContingut(), PDO::PARAM_STR);
        $stmt->bindValue(':id_usuari', $doc->getIdUsuari(), PDO::PARAM_INT);
        $stmt->execute();

        // Id autoincremental de la fila que acabem d'inserir
        return (int) $this->PDO->lastInsertId();
    }

    // UN DOCUMENT DE L'USUARI → Document o null
    // (el AND id_usuari fa que ningú pugui obrir documents d'un altre canviant l'id de la URL)
    public function getDocById(int $idDoc, int $idUsuari): ?Document
    {
        $stmt = $this->PDO->prepare(
            "SELECT * FROM document WHERE id_document = :id AND id_usuari = :usuari"
        );
        $stmt->bindValue(':id', $idDoc, PDO::PARAM_INT);
        $stmt->bindValue(':usuari', $idUsuari, PDO::PARAM_INT);
        $stmt->execute();

        // fetch retorna la fila o false
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        return $fila ? $this->toDocument($fila) : null;
    }

    // TOTS ELS DOCUMENTS DE L'USUARI : array de Document o null si no en té
    // (sempre amb un ordre: els més recents primer)
    public function getAllDocByUser(int $idUsuari): ?array
    {
        $stmt = $this->PDO->prepare(
            "SELECT * FROM document WHERE id_usuari = :usuari " . $this->OrdreConsulta('recent')
        );
        $stmt->bindValue(':usuari', $idUsuari, PDO::PARAM_INT);
        $stmt->execute();

        $files = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (empty($files)) {
            return null;      // no té documents
        }

        $docs = [];
        foreach ($files as $fila) {
            $docs[] = $this->toDocument($fila);
        }
        return $docs;
    }

    // DESAR UN DOCUMENT (títol, contingut i si és privat)
    // $privat: 1 = privat, 0 = públic
    public function insertContingut(string $titol, string $txt, int $id_user, int $id_doc, int $privat): void
    {
        $stmt = $this->PDO->prepare(
            "UPDATE document
             SET titol = :titol, contingut = :contingut, privat = :visio
             WHERE id_document = :id AND id_usuari = :usuari"
        );
        $stmt->bindValue(':titol', $titol, PDO::PARAM_STR);
        $stmt->bindValue(':contingut', $txt, PDO::PARAM_STR);
        $stmt->bindValue(':visio', $privat, PDO::PARAM_INT);
        $stmt->bindValue(':id', $id_doc, PDO::PARAM_INT);
        $stmt->bindValue(':usuari', $id_user, PDO::PARAM_INT);
        $stmt->execute();
    }

    // ESBORRAR UN DOCUMENT DE L'USUARI : true si l'ha esborrat
    public function deleteDoc(int $idDoc, int $idUsuari): bool
    {
        $stmt = $this->PDO->prepare(
            "DELETE FROM document WHERE id_document = :id AND id_usuari = :usuari"
        );
        $stmt->bindValue(':id', $idDoc, PDO::PARAM_INT);
        $stmt->bindValue(':usuari', $idUsuari, PDO::PARAM_INT);
        $stmt->execute();

        // rowCount = quantes files ha esborrat (0 si no era seu o no existia)
        return $stmt->rowCount() > 0;
    }


    /* HOME (paginació + ordre + cerca)  */

    // QUANTS DOCUMENTS TÉ L'USUARI (per calcular les pàgines)
    // Si hi ha cerca, només compta els que la contenen
    public function numeroTotal(int $id_user, string $cercar = ""): int
    {
        // Filtre de cerca: només s'afegeix si n'hi ha
        $filtreCerca = $cercar !== ""
            ? " AND (titol LIKE :cercaTitol OR contingut LIKE :cercaContingut) "
            : "";

        $stmt = $this->PDO->prepare(
            "SELECT COUNT(*) FROM document WHERE id_usuari = :id " . $filtreCerca
        );

        $stmt->bindValue(':id', $id_user, PDO::PARAM_INT);
        if ($cercar !== "") {
            $patro = "%$cercar%";   // % = qualsevol cosa → que CONTINGUI la paraula
            $stmt->bindValue(':cercaTitol', $patro, PDO::PARAM_STR);
            $stmt->bindValue(':cercaContingut', $patro, PDO::PARAM_STR);
        }

        $stmt->execute();
        // COUNT(*) torna un text: el passem a int
        return (int) $stmt->fetchColumn();
    }

    // DOCUMENTS D'UNA PÀGINA DE L'USUARI → array de Document o null
    // $limit = quants per pàgina, $salt = quants se salta (OFFSET)
    public function postPerpage(int $limit, int $salt, int $id_user, string $ordre = "recent", string $cercar = ""): ?array
    {
        $ordreDefault = $this->OrdreConsulta($ordre);
        $filtreCerca = $cercar !== ""
            ? " AND (titol LIKE :cercaTitol OR contingut LIKE :cercaContingut) "
            : "";

        // Ordre: WHERE  filtre de cerca → ORDER BY → LIMIT
        $stmt = $this->PDO->prepare(
            "SELECT * FROM document WHERE id_usuari = :user " . $filtreCerca . $ordreDefault . " LIMIT :salt , :limitar "
        );

        // LIMIT i OFFSET han de ser INT (amb text MySQL dona error)
        $stmt->bindValue(':limitar', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':salt', $salt, PDO::PARAM_INT);
        $stmt->bindValue(':user', $id_user, PDO::PARAM_INT);

        if ($cercar !== "") {
            $patro = "%$cercar%";
            $stmt->bindValue(':cercaTitol', $patro, PDO::PARAM_STR);
            $stmt->bindValue(':cercaContingut', $patro, PDO::PARAM_STR);
        }

        // Amb bindValue, l'execute va SENSE array (si no, ignoraria els bindValue)
        $stmt->execute();
        $files = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($files)) {
            return null;
        }

        $docs = [];
        foreach ($files as $fila) {
            $docs[] = $this->toDocument($fila);
        }
        return $docs;
    }


    /* DOCUMENTS PÚBLICS*/

    // UN DOCUMENT PÚBLIC (de qualsevol usuari) : Document o null
    public function getPublicDocById(int $idDoc): ?Document
    {
        $stmt = $this->PDO->prepare(
            "SELECT * FROM document WHERE id_document = :id AND privat = 0"
        );
        $stmt->bindValue(':id', $idDoc, PDO::PARAM_INT);
        $stmt->execute();

        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        //Comprovar que  retorna una fila 
        return $fila ? $this->toDocument($fila) : null;
    }

    /**
     * DOCUMENTS PÚBLICS D'UNA PÀGINA, amb el nom de l'autor
     * @return array  Cada element: ['doc' => Document, 'autor' => ['nom', 'cognom']]
     * JOIN amb usuari per treure el nom → les columnes porten "d." i "u."
     */
    public function getPublicsDocs(int $limit, int $salt, string $ordre = "recent", string $cercar = ""): array
    {
        $filtreCerca = $cercar !== ""
            ? " AND (d.titol LIKE :cercaTitol OR d.contingut LIKE :cercaContingut) "
            : "";
        $ordreDefault = $this->OrdreConsulta($ordre, "d");

        $stmt = $this->PDO->prepare(
            "SELECT d.*, u.nom, u.cognom
             FROM document d
             INNER JOIN usuari u ON u.id_usuari = d.id_usuari
             WHERE d.privat = 0 " . $filtreCerca . $ordreDefault . " LIMIT :limitar OFFSET :salt"
        );
        $stmt->bindValue(':limitar', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':salt', $salt, PDO::PARAM_INT);
        if ($cercar !== "") {
            $patro = "%$cercar%";
            $stmt->bindValue(':cercaTitol', $patro, PDO::PARAM_STR);
            $stmt->bindValue(':cercaContingut', $patro, PDO::PARAM_STR);
        }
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

    // QUANTS DOCUMENTS PÚBLICS HI HA (per calcular les pàgines)
    // Mateix filtre de cerca que getPublicsDocs (si no, la paginació no quadra)
    public function countPublicDocs(string $cercar = ""): int
    {
        $filtreCerca = $cercar !== ""
            ? " AND (titol LIKE :cercaTitol OR contingut LIKE :cercaContingut) "
            : "";

        // Aquí no hi ha JOIN : les columnes no porten "d."
        $stmt = $this->PDO->prepare("SELECT COUNT(*) FROM document WHERE privat = 0 " . $filtreCerca);
        if ($cercar !== "") {
            $patro = "%$cercar%";
            $stmt->bindValue(':cercaTitol', $patro, PDO::PARAM_STR);
            $stmt->bindValue(':cercaContingut', $patro, PDO::PARAM_STR);
        }
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }


    /* FUNCIONS PRIVATS */

    // CONVERTIR UNA FILA DE LA BD EN UN OBJECTE Document
    private function toDocument(array $fila): Document
    {
        return new Document(
            (int) $fila['id_document'],          // 1. id
            $fila['titol'] ?? '',                // 2. títol
            $fila['contingut'] ?? '',            // 3. contingut
            (int) $fila['id_usuari'],            // 4. id usuari
            $fila['data_creacio'] ?? null,       // 5. data creació
            $fila['fecha_modificacion'] ?? null, // 6. data modificació
            (bool) $fila['privat']               // 7. privat (0/1 → false/true)
        );
    }

    // TROS D'SQL PER ORDENAR segons l'opció triada
    // L'ORDER BY no es pot fer amb bindValue (són noms de columna, no valors):
    // el switch només deixa passar textos escrits per nosaltres → segur
    // $alias = "d" quan la consulta té JOIN (d.titol...)
    private function OrdreConsulta(string $ordre, string $alias = ''): string
    {
        // si hi ha alias, li posem el punt: "d."
        $a = $alias !== '' ? $alias . '.' : '';

        // Segona columna (id_document) = desempat si dues files tenen el mateix valor
        switch ($ordre) {
            case "antic":
                return "ORDER BY {$a}fecha_modificacion ASC, {$a}id_document ASC";
            case "az":
                return "ORDER BY {$a}titol ASC, {$a}id_document ASC";
            case "za":
                return "ORDER BY {$a}titol DESC, {$a}id_document DESC";
            default:   // "recent" o qualsevol valor estrany
                return "ORDER BY {$a}fecha_modificacion DESC, {$a}id_document DESC";
        }
    }
}