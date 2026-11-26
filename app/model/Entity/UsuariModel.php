<?php

class Usuari
{
    private ?int $idUsuari;
    private string $nom;
    private string $cognom;
    private string $email;
    private string $password;

    public function __construct(
        ?int $idUsuari,
        string $nom,
        string $cognom,
        string $email,
        string $password
    ) {
        //PER INTEREATUAR AMB EL PROPI OBJETE AMB   $this->propietat
        $this->idUsuari = $idUsuari;
        $this->nom      = $nom;
        $this->cognom   = $cognom;
        $this->email    = $email;
        $this->password = $password;
    }

    // Getters
    public function getIdUsuari(): ?int
    {
        return $this->idUsuari;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getCognom(): string
    {
        return $this->cognom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    // Setters
    public function setIdUsuari(?int $idUsuari): void
    {
        $this->idUsuari = $idUsuari;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function setCognom(string $cognom): void
    {
        $this->cognom = $cognom;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }
}
?>