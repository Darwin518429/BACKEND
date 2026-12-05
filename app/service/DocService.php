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

public function  getcountDoc(){
  return $this->dao->numeroTotal();
}
public function insertContent(string $titol, string $txt, int $id_user,int $id_doc){

//COMPROVACIONS
$this->dao->insertContingut($titol,$txt,$id_user,$id_doc);
}

public function getAllDocs(int $id){
//COMROVACIONS
 return $this->dao->getAllDocByUser($id);    
}




//TODO: CORREGIR ESTA FUNCION
function perPagina(int $limit, int $salt, int $user){


    return $this->dao->postPerpage($limit, $salt,  $user);

  /*  
  $this->dao->postPerpage($limit, $salt,  $user)
  foreach ($this->dao->postPerpage($limit, $salt,  $user) as $doc) {

        $Text =  "
                            <a class='tarjeta' href='/Practicas/Backend/pt04_Darwin_Biag/app/controller/documents.php?id=<?php echo  (int){$doc['id_document']} ?>'>
                                <div class='tarjeta-icona'>
                                    <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64' fill='#F4F0EB' stroke='#000'
                                        stroke-width='3' stroke-linecap='round' stroke-linejoin='round'>
                                        <path d='M8 16h28v44H8z' />
                                        <path d='M14 12h28v44H14z' />
                                        <path d='M20 8h22l12 12v36H20z' />
                                        <path d='M42 8v12h12' fill='none' />
                                        <path d='M26 30h20M26 36h20M26 42h20M26 48h20' fill='none' />
                                    </svg>
                                </div>
                                <div class='tarjeta-nom'><?php echo  htmlspecialchars({$doc['titol']} !== '' ? {$doc['titol']} : 'Document sense títol') ?>
                                </div>
                            </a>
";
    }

    return $Text;*/
}






}



?>