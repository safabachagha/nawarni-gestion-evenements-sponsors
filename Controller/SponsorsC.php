<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../model/Sponsors.php';

class SponsorsC {

    public function listSponsors(){
        $sql = "SELECT * FROM sponsors ORDER BY nomSp ASC"; // ASC pour trier par ordre croissant (A à Z)
        $db = config::getConnexion();
        try {
            $q = $db->query($sql);
            $result = $q->fetchAll();
    
            $listeSponsors = [];
    
            foreach ($result as $row) {
                $sponsor = new Sponsor(
                    $row['idSp'],
                    $row['nomSp'],
                    $row['imageSp'],
                    $row['montantSp'],
                    $row['contactSp'],
                    $row['adresseSp']
                );
                $listeSponsors[] = $sponsor;
            }
    
            return $listeSponsors;
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }
    
    
    public function selectSponsor($idSp){
        $sql = "SELECT * FROM sponsors WHERE idSp=:idSp";
        $db = config::getConnexion();
        try {
            $q = $db->prepare($sql);
            $q->bindValue(':idSp',$idSp);
            $q->execute();
            $r = $q->fetch();
            return $r;
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }

    

    public function deleteSponsor($idSp){
        $sql = "DELETE FROM sponsors WHERE idSp=:idSp";
        $db = config::getConnexion();
        try {
            $q = $db->prepare($sql);
            $q->bindValue(':idSp', $idSp);
            $q->execute();
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }

    public function addSponsor($sponsor){
        $sql = "INSERT INTO sponsors (idSp, nomSp, imageSp, montantSp, contactSp, adresseSp) VALUES (null, :nom, :imageSp, :montant, :contact, :adresse)";
        $db = config::getConnexion();
        try {
            $q = $db->prepare($sql);
            $q->bindValue(':nom', $sponsor->getNomSp());
            $q->bindValue(':imageSp', $sponsor->getImageSp());
            $q->bindValue(':montant', $sponsor->getMontantSp());
            $q->bindValue(':contact', $sponsor->getContactSp());
            $q->bindValue(':adresse', $sponsor->getAdresseSp());
            $q->execute();
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }

    public function updateSponsor($idSp, $sponsor){
        $sql = "UPDATE sponsors SET nomSp=:nom, imageSp=:imageSp, montantSp=:montant, contactSp=:contact, adresseSp=:adresse WHERE idSp=:idSp";
        $db = config::getConnexion();
        try {
            $q = $db->prepare($sql);
            $q->bindValue(':idSp', $idSp);
            $q->bindValue(':nom', $sponsor->getNomSp());
            $q->bindValue(':imageSp', $sponsor->getImageSp());
            $q->bindValue(':montant', $sponsor->getMontantSp());
            $q->bindValue(':contact', $sponsor->getContactSp());
            $q->bindValue(':adresse', $sponsor->getAdresseSp());
            $q->execute();
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }



    public function listSponsorAddresses(){
        $sql = "SELECT adresseSp FROM sponsors";
        $db = config::getConnexion();
        try {
            $q = $db->query($sql);
            $result = $q->fetchAll(PDO::FETCH_COLUMN);
            return $result;
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }
     
   


     public function afficheEvenements($idSp){
        try {
            $pdo = config::getConnexion();
            $query = $pdo->prepare("
                SELECT e.* 
                FROM evenement e 
                INNER JOIN sponsorer s ON e.idEv = s.idEv
                WHERE s.idSp = :id
            ");
    
            $query->execute(['id' => $idSp]);
            return $query->fetchAll();
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }
    

public function afficheSponsors(){
        try {
            $pdo = config::getConnexion();
            $query = $pdo->prepare("SELECT * FROM sponsors");

            $query->execute();
            return $query->fetchAll();
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }


   

}
?>
