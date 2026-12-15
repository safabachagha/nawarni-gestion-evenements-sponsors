<?php

class User {
    
    // Déclaration des attributs
    private ?int $id = null;
    private string $nom;
    private string $prenom;
    private string $email;
    private string $mdp;
    private string $niveau;
    private string $fonctionalite;
    private ?string $cin;
    private ?string $telephone;
    private int $bloque;
    private int $accept;

    // Déclaration du constructeur
    public function __construct($nom, $prenom, $email, $mdp, $niveau, $fonctionalite, $cin, $telephone, $id = null) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->mdp = $mdp;
        $this->niveau = $niveau;
        $this->fonctionalite = $fonctionalite;
        $this->cin = $cin;
        $this->bloque=0;
        $this->accept=0;
        $this->telephone=$telephone;
    }




    
    // declaration des getters & setters
    public function getId()
    {
        return $this->id;
    }
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }
    public function gettelephone()
    {
        return $this->telephone;
    }
    public function settelephone($telephone)
    {
        $this->telephone = $telephone;

        return $this;
    }
 
    public function getnom()
    {
        return $this->nom;
    }
    public function setnom($lastname)
    {
        $this->nom = $lastname;

        return $this;
    }


    public function getprenom()
    {
        return $this->prenom;
    }
    public function setprenom($firstname)
    {
        $this->prenom = $firstname;

        return $this;
    }


    public function getemail()
    {
        return $this->email;
    }
    public function setemail($email)
    {
        $this->email = $email;

        return $this;
    }


    public function getmdp()
    {
        return $this->mdp;
    }
    public function setmdp($mdp)
    {
        $this->mdp = $mdp;

        return $this;
    }

    public function getniveau()
    {
        return $this->niveau;
    }
    public function setniveau($niveau)
    {
        $this->niveau = $niveau;

        return $this;
    }

    public function getfonctionalite()
    {
        return $this->fonctionalite;
    }
    public function setfonctionalite($fonctionalite)
    {
        $this->fonctionalite= $fonctionalite;

        return $this;
    }

    public function getcin()
    {
        return $this->cin;
    }
    public function setcin($cin)
    {
        $this->cin= $cin;

        return $this;
    }
}

?>