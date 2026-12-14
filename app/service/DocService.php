<?php
require_once __DIR__ . "/../../config/db-connection.php";
require_once __DIR__ . "/../model/Entity/DocumentModel.php";
require_once __DIR__ . "/../dao/documentdao.php";

class docService{

private docDAO $dao;

public function __construct() {
    $this->dao = new  docDAO(Connection::createConn());
}

/* 

    private ?int $idDocument;
    private string $titol;
    private string $contingut;
    private int $idUsuari;
    private ?int $idCarpeta;
    private ?string $dataCreacio;
    private ?string $fechaModificacion;

*/
public function crearDocument(Document $doc):int{
if($doc === null) throw new Exception("Error de  creacio del document");

    if (trim($doc->getTitol()) === '') {
        throw new Exception("El títol és obligatori");
    }


return  $this->dao->createDoc($doc);
}


public function getDocumentid(int $idDoc, int $idUsuari):Document{
if($idDoc === null || $idUsuari === null) throw new Exception("Error en introduir  document");

 $doc =    $this->dao->getDocById($idDoc,$idUsuari);
if($doc === null )  throw new Exception("Error en obtneir document");
return $doc;
}

public function  getcountDoc(int $id_usuari):int{
    if($id_usuari < 0)  throw new Exception("Error en  obtenir num docs");

  return $this->dao->numeroTotal($id_usuari);
}
public function insertContent(string $titol, string $txt, int $id_user,int $id_doc,int $privat):void{
if($titol === '')  throw new Exception("Error en  titol");
if($id_doc < 0)  throw new Exception("Error en  id docs");
if($id_user < 0)  throw new Exception("Error en   id user docs");
if($privat === null)  throw new Exception("Error en  crear el document");
//COMPROVACIONS
$this->dao->insertContingut($titol,$txt,$id_user,$id_doc,$privat);
}

public function getAllDocs(int $id):array{
      if ($id <= 0) {
            throw new Exception("Usuari no vàlid");
        }
        return $this->dao->getAllDocByUser($id) ?? [];
}




public function perPagina(int $limit, int $salt, int $user): array
{
    if ($user <= 0) {
        throw new Exception("Usuari no vàlid");
    }

    if ($limit <= 0 || $limit > 50) {
        throw new Exception("Quantitat de resultats no vàlida");
    }

    if ($salt < 0) {
        throw new Exception("Pàgina no vàlida");
    }

    $docs = $this->dao->postPerpage($limit, $salt, $user);

    // Si el DAO no troba documents (null), retornem un array buit
    return $docs ?? [];
}


public function esborrarDoc(int $id_doc, int $id_user):void{
        if ($id_doc <= 0 || $id_user <= 0) {
        throw new Exception("Document no vàlid");
    }

    if (!$this->dao->deleteDoc($id_doc, $id_user)) {
        throw new Exception("No s'ha pogut eliminar el document");
    }

}


public function llistarPublics(): array
{
    return $this->dao->getPublicDocs();
}


public function getDocumentPublic (int $id){

return $this->dao->getPublicDocById($id);
}

// ─── Dins de la classe docService (substitueix el llistarPublics que tenies) ───

    /** @return array  Cada element: ['doc' => Document, 'autor' => array] */
    public function llistarPublicsPagina(int $pagina, int $quantitat): array
    {
        if ($quantitat <= 0) {
            throw new Exception("Quantitat de resultats no vàlida");
        }
        $salt = max(0, ($pagina - 1) * $quantitat);
        return $this->dao->getPublicsDocs($quantitat, $salt);
    }

    public function totalPaginesPublics(int $quantitat): int
    {
        $total = $this->dao->countPublicDocs();
        return max(1, (int) ceil($total / $quantitat));
    }
}



?>