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

    function getDoc(string $titol)
    {
        $consulta = $this->PDO->prepare(
            "SELECT * FROM  document  WHERE titol = :titol"
        );

        $consulta->execute(['titol' => $titol]);

        return  $consulta->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}
