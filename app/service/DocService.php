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
public function crearDocument(Document $doc){
if($doc === null) throw new Exception("Error de  creacio del document");

    if (trim($doc->getTitol()) === '') {
        throw new Exception("El títol és obligatori");
    }


return  $this->dao->createDoc($doc);
}


public function getDocumentid(int $idDoc, int $idUsuari){
if($idDoc === null || $idUsuari === null) throw new Exception("Error en obtenir document");

 return    $this->dao->getDocById($idDoc,$idUsuari);

}


public function insertContent(string $titol, string $txt, int $id_user,int $id_doc){

//COMPROVACIONS
$this->dao->insertContingut($titol,$txt,$id_user,$id_doc);
}

public function getAllDocs(int $id){
//COMROVACIONS
 return $this->dao->getAllDocByUser($id);    
}

}



?>