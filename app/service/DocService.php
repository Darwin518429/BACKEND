<?php
/* 
   DOCSERVICE

   Les REGLES dels documents: valida les dades abans de cridar
   el DAO i llança Exception si alguna cosa no és vàlida.
   El controlador captura l'Exception i mostra el missatge.
   
*/
require_once __DIR__ . "/../../config/db-connection.php";
require_once __DIR__ . "/../model/Entity/DocumentModel.php";
require_once __DIR__ . "/../dao/documentdao.php";

class docService
{
    private docDAO $dao;

    // Longitud màxima del títol (a la BD és VARCHAR(100))
    // Propietat normal de l'objecte → es llegeix amb $this->maxTitol
    private int $maxTitol = 100;

    public function __construct()
    {
        $this->dao = new docDAO(Connection::createConn());
    }


    /*  DOCUMENTS DE L'USUARI  */

    // CREAR DOCUMENT : retorna l'id nou
    public function crearDocument(Document $doc): int
    {
        // (No cal mirar si $doc és null: el tipus "Document" ja no ho permet)
        $this->validarTitol($doc->getTitol());

        return $this->dao->createDoc($doc);
    }

    // UN DOCUMENT DE L'USUARI : Document (o Exception si no existeix o no és seu)
    public function getDocumentid(int $idDoc, int $idUsuari): Document
    {
        $this->validarId($idDoc, "Document no vàlid");
        $this->validarId($idUsuari, "Usuari no vàlid");

        $doc = $this->dao->getDocById($idDoc, $idUsuari);
        if ($doc === null) {
            throw new Exception("No s'ha trobat el document");
        }
        return $doc;
    }

    // DESAR EL DOCUMENT (títol, contingut i visibilitat)
    // $privat: 1 = privat, 0 = públic
    public function insertContent(string $titol, string $txt, int $id_user, int $id_doc, int $privat): void
    {
        $this->validarTitol($titol);
        $this->validarId($id_doc, "Document no vàlid");
        $this->validarId($id_user, "Usuari no vàlid");

        if ($privat !== 0 && $privat !== 1) {
            throw new Exception("Visibilitat no vàlida");
        }

        $this->dao->insertContingut(trim($titol), $txt, $id_user, $id_doc, $privat);
    }

    // ESBORRAR UN DOCUMENT DE L'USUARI
    public function esborrarDoc(int $id_doc, int $id_user): void
    {
        $this->validarId($id_doc, "Document no vàlid");
        $this->validarId($id_user, "Usuari no vàlid");

        // El DAO retorna false si no l'ha esborrat (no existeix o no és seu)
        if (!$this->dao->deleteDoc($id_doc, $id_user)) {
            throw new Exception("No s'ha pogut eliminar el document");
        }
    }


    /* ==================== HOME (paginació + ordre + cerca) ==================== */

    // QUANTS DOCUMENTS TÉ L'USUARI (amb la cerca, si n'hi ha)
    public function getcountDoc(int $id_usuari, string $cercar = ""): int
    {
        $this->validarId($id_usuari, "Usuari no vàlid");

        return $this->dao->numeroTotal($id_usuari, trim($cercar));
    }

    // DOCUMENTS D'UNA PÀGINA DE L'USUARI → array (buit si no n'hi ha)
    public function perPagina(int $limit, int $salt, int $user, string $ordre = "recent", string $cercar = ""): array
    {
        $this->validarId($user, "Usuari no vàlid");

        if ($limit <= 0 || $limit > 50) {
            throw new Exception("Quantitat de resultats no vàlida");
        }
        if ($salt < 0) {
            throw new Exception("Pàgina no vàlida");
        }

        $docs = $this->dao->postPerpage($limit, $salt, $user, $ordre, trim($cercar));

        // Si el DAO no troba documents (null), retornem un array buit
        return $docs ?? [];
    }


    /* ==================== DOCUMENTS PÚBLICS ==================== */

    // UN DOCUMENT PÚBLIC → Document o null si no existeix o és privat
    // (el controlador decideix què fer si és null)
    public function getDocumentPublic(int $id): ?Document
    {
        if ($id <= 0) {
            return null;
        }
        return $this->dao->getPublicDocById($id);
    }

    /** DOCUMENTS PÚBLICS D'UNA PÀGINA
     *  @return array  Cada element: ['doc' => Document, 'autor' => ['nom', 'cognom']] */
    public function llistarPublicsPagina(int $pagina, int $quantitat, string $ordre = 'recent', string $cercar = ''): array
    {
        if ($quantitat <= 0 || $quantitat > 50) {
            throw new Exception("Quantitat de resultats no vàlida");
        }

        // Pàgina 1 → salt 0, pàgina 2 → salt $quantitat... (max per no tenir salts negatius)
        $salt = max(0, ($pagina - 1) * $quantitat);
        return $this->dao->getPublicsDocs($quantitat, $salt, $ordre, trim($cercar));
    }

    // QUANTES PÀGINES DE PÚBLICS HI HA (mínim 1)
    public function totalPaginesPublics(int $quantitat, string $cercar = ""): int
    {
        // Sense això, dividir per 0 donaria un error fatal
        if ($quantitat <= 0) {
            throw new Exception("Quantitat de resultats no vàlida");
        }

        $total = $this->dao->countPublicDocs(trim($cercar));
        return max(1, (int) ceil($total / $quantitat));
    }


    /* ==================== AJUDANTS (privats) ==================== */

    // Un id ha de ser més gran que 0
    private function validarId(int $id, string $missatge): void
    {
        if ($id <= 0) {
            throw new Exception($missatge);
        }
    }

    // El títol no pot ser buit ni passar de $maxTitol caràcters
    private function validarTitol(string $titol): void
    {
        $titol = trim($titol);

        if ($titol === '') {
            throw new Exception("El títol és obligatori");
        }
        if (mb_strlen($titol) > $this->maxTitol) {
            throw new Exception("El títol no pot tenir més de " . $this->maxTitol . " caràcters");
        }
    }
}