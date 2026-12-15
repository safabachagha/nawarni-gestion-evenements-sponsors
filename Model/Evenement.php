<?php

class Evenement {
    
    // Déclaration des attributs
    private ?int $idEv = null;
    private string $nomEv;
    private string $descriptionEv;
    private string $prixEv;
    private string $dateEv;
    private int $nombreDePlacesEv;
    private string $dureeEv;
    private string $heureEv;
    private string $lieuEv;
    private string $imageEv;

    // Déclaration du constructeur
    public function __construct(?int $idEv = null, string $nomEv, string $descriptionEv, string $prixEv, string $dateEv, int $nombreDePlacesEv, string $dureeEv, string $heureEv, string $lieuEv, string $imageEv) {
        $this->idEv = $idEv;
        $this->nomEv = $nomEv;
        $this->descriptionEv = $descriptionEv;
        $this->prixEv = $prixEv;
        $this->dateEv = $dateEv;
        $this->nombreDePlacesEv = $nombreDePlacesEv;
        $this->dureeEv = $dureeEv;
        $this->heureEv = $heureEv;
        $this->lieuEv = $lieuEv;
        $this->imageEv = $imageEv;
    }

    // Déclaration des getters & setters
    public function getIdEv(): ?int {
        return $this->idEv;
    }
    public function setIdEv(?int $idEv): self {
        $this->idEv = $idEv;
        return $this;
    }

    public function getNomEv(): string {
        return $this->nomEv;
    }
    public function setNomEv(string $nomEv): self {
        $this->nomEv = $nomEv;
        return $this;
    }

    public function getDescriptionEv(): string {
        return $this->descriptionEv;
    }
    public function setDescriptionEv(string $descriptionEv): self {
        $this->descriptionEv = $descriptionEv;
        return $this;
    }

    public function getPrixEv(): string {
        return $this->prixEv;
    }
    public function setPrixEv(string $prixEv): self {
        $this->prixEv = $prixEv;
        return $this;
    }

    public function getDateEv(): string {
        return $this->dateEv;
    }
    public function setDateEv(string $dateEv): self {
        $this->dateEv = $dateEv;
        return $this;
    }

    public function getNombreDePlacesEv(): int {
        return $this->nombreDePlacesEv;
    }
    public function setNombreDePlacesEv(int $nombreDePlacesEv): self {
        $this->nombreDePlacesEv = $nombreDePlacesEv;
        return $this;
    }

    public function getDureeEv(): string {
        return $this->dureeEv;
    }
    public function setDureeEv(string $dureeEv): self {
        $this->dureeEv = $dureeEv;
        return $this;
    }

    public function getHeureEv(): string {
        return $this->heureEv;
    }
    public function setHeureEv(string $heureEv): self {
        $this->heureEv = $heureEv;
        return $this;
    }

    public function getLieuEv(): string {
        return $this->lieuEv;
    }
    public function setLieuEv(string $lieuEv): self {
        $this->lieuEv = $lieuEv;
        return $this;
    }

    public function getImageEv(): string {
        return $this->imageEv;
    }
    public function setImageEv(string $imageEv): self {
        $this->imageEv = $imageEv;
        return $this;
    }
}
?>
