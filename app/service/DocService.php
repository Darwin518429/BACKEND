<?php
require_once  __DIR__ . "/../dao/documentdao.php";

class docService{

private docDAO $dao;

public function __construct() {
    $this->dao = new  docDAO(Connection::createConn());
}


public function crearDocument(Document $doc){
if($doc === null) throw new Exception("Error den creacio del document");
return  $this->dao->createDoc($doc);
}
}



?>