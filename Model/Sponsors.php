<?php
class Sponsor {
    
    // Déclaration des attributs
    private ?int $idSp = null;
    private string $nomSp;
    private string $imageSp;
    private string $montantSp; // Changement du type en string
    private string $contactSp;
    private string $adresseSp;

    // Déclaration du constructeur
    public function __construct(?int $idSp = null, string $nomSp, string $imageSp, string $montantSp, string $contactSp, string $adresseSp) {
        $this->idSp = $idSp;
        $this->nomSp = $nomSp;
        $this->imageSp = $imageSp;
        $this->montantSp = $montantSp; // Attribution directe de la valeur
        $this->contactSp = $contactSp;
        $this->adresseSp = $adresseSp;
    }

    // Déclaration des getters & setters
    public function getIdSp(): ?int {
        return $this->idSp;
    }
    public function setIdSp(?int $idSp): self {
        $this->idSp = $idSp;
        return $this;
    }

    public function getNomSp(): string {
        return $this->nomSp;
    }
    public function setNomSp(string $nomSp): self {
        $this->nomSp = $nomSp;
        return $this;
    }

    public function getImageSp(): string {
        return $this->imageSp;
    }
    public function setImageSp(string $imageSp): self {
        $this->imageSp = $imageSp;
        return $this;
    }

    public function getMontantSp(): string { // Changement du type de retour en string
        return $this->montantSp;
    }
    public function setMontantSp(string $montantSp): self {
        $this->montantSp = $montantSp;
        return $this;
    }

    public function getContactSp(): string {
        return $this->contactSp;
    }
    public function setContactSp(string $contactSp): self {
        $this->contactSp = $contactSp;
        return $this;
    }

    public function getAdresseSp(): string {
        return $this->adresseSp;
    }
    public function setAdresseSp(string $adresseSp): self {
        $this->adresseSp = $adresseSp;
        return $this;
    }
}
?>