<?php

class Document
{
    private ?int $idDocument;
    private string $titol;
    private string $contingut;
    private int $idUsuari;
    private ?int $idCarpeta;
    private ?string $dataCreacio;
    private ?string $fechaModificacion;

    public function __construct(
        ?int $idDocument = null,
        string $titol = '',
        string $contingut = '',
        int $idUsuari = 0,
        ?int $idCarpeta = null,
        ?string $dataCreacio = null,
        ?string $fechaModificacion = null
    ) {
        $this->idDocument        = $idDocument;
        $this->titol             = $titol;
        $this->contingut         = $contingut;
        $this->idUsuari          = $idUsuari;
        $this->idCarpeta         = $idCarpeta;
        $this->dataCreacio       = $dataCreacio;
        $this->fechaModificacion = $fechaModificacion;
    }

    // Getters
    public function getIdDocument(): ?int { return $this->idDocument; }
    public function getTitol(): string { return $this->titol; }
    public function getContingut(): string { return $this->contingut; }
    public function getIdUsuari(): int { return $this->idUsuari; }
    public function getIdCarpeta(): ?int { return $this->idCarpeta; }
    public function getDataCreacio(): ?string { return $this->dataCreacio; }
    public function getFechaModificacion(): ?string { return $this->fechaModificacion; }

    // Setters
    public function setIdDocument(?int $idDocument): void { $this->idDocument = $idDocument; }
    public function setTitol(string $titol): void { $this->titol = $titol; }
    public function setContingut(string $contingut): void { $this->contingut = $contingut; }
    public function setIdUsuari(int $idUsuari): void { $this->idUsuari = $idUsuari; }
    public function setIdCarpeta(?int $idCarpeta): void { $this->idCarpeta = $idCarpeta; }
    public function setDataCreacio(?string $dataCreacio): void { $this->dataCreacio = $dataCreacio; }
    public function setFechaModificacion(?string $fechaModificacion): void { $this->fechaModificacion = $fechaModificacion; }
}