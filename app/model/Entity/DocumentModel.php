<?php

class Document
{
    private ?int $idDocument;
    private string $titol;
    private string $contingut;
    private int $idUsuari;
    private ?string $dataCreacio;
    private ?string $fechaModificacion;
    private bool $privat;

    public function __construct(
        ?int $idDocument = null,
        string $titol = '',
        string $contingut = '',
        int $idUsuari = 0,
        ?string $dataCreacio = null,
        ?string $fechaModificacion = null,
        bool $privat = true                 // opcional: per defecte, privat
    ) {
        $this->idDocument        = $idDocument;
        $this->titol             = $titol;
        $this->contingut         = $contingut;
        $this->idUsuari          = $idUsuari;
        $this->dataCreacio       = $dataCreacio;
        $this->fechaModificacion = $fechaModificacion;
        $this->privat            = $privat;
    }

    // Getters
    public function getIdDocument(): ?int { return $this->idDocument; }
    public function getTitol(): string { return $this->titol; }
    public function getContingut(): string { return $this->contingut; }
    public function getIdUsuari(): int { return $this->idUsuari; }
    public function getDataCreacio(): ?string { return $this->dataCreacio; }
    public function getFechaModificacion(): ?string { return $this->fechaModificacion; }
    public function isPrivat(): bool { return $this->privat; }

    // Setters
    public function setIdDocument(?int $idDocument): void { $this->idDocument = $idDocument; }
    public function setTitol(string $titol): void { $this->titol = $titol; }
    public function setContingut(string $contingut): void { $this->contingut = $contingut; }
    public function setIdUsuari(int $idUsuari): void { $this->idUsuari = $idUsuari; }
    public function setDataCreacio(?string $dataCreacio): void { $this->dataCreacio = $dataCreacio; }
    public function setFechaModificacion(?string $fechaModificacion): void { $this->fechaModificacion = $fechaModificacion; }
    public function setPrivat(bool $privat): void { $this->privat = $privat; }
}