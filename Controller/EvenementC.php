<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../model/Evenement.php';

class EvenementC {

    public function listEvenements(){
        $sql = "SELECT *, DATE_FORMAT(heureEv, '%H:%i') AS heure FROM evenement  ORDER BY  dateEv DESC"; // Formater l'heure
        $db = config::getConnexion();
        try {
            $q = $db->prepare($sql);
            $q->execute();
            $result = $q->fetchAll();
    
            $listeEvenements = []; // Tableau pour stocker les objets Evenement
    
            foreach ($result as $row) {
                // Créer un nouvel objet Evenement pour chaque ligne de résultat
                $evenement = new Evenement(
                    $row['idEv'],
                    $row['nomEv'],
                    $row['descriptionEv'],
                    $row['prixEv'],
                    $row['dateEv'],
                    $row['nombreDePlacesEv'],
                    $row['dureeEv'],
                    $row['heure'],
                    $row['lieuEv'],
                    $row['imageEv']
                );
                // Ajouter l'objet Evenement au tableau
                $listeEvenements[] = $evenement;
            }
    
            return $listeEvenements;
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }
    
    
    
    public function selectEvenement($idEv){
        $sql = "SELECT * FROM evenement WHERE idEv=:idEv";
        $db = config::getConnexion();
        try {
            $q = $db->prepare($sql);
            $q->bindValue(':idEv',$idEv);
            $q->execute();
            $r = $q->fetch();
            return $r;
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }

    public function deleteEvenement($idEv){
        $sql = "DELETE FROM evenement WHERE idEv=:idEv";
        $db = config::getConnexion();
        try {
            $q = $db->prepare($sql);
            $q->bindValue(':idEv', $idEv);
            $q->execute();
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }

    public function addEvenement($evenement){
        $sql = "INSERT INTO evenement (idEv, nomEv, descriptionEv, prixEv, dateEv, nombreDePlacesEv, dureeEv, heureEv, lieuEv, imageEv) VALUES (null, :nom, :description, :prix, :date, :nombreDePlaces, :duree, :heure, :lieu, :imageEv)";
        $db = config::getConnexion();
        try {
            $q = $db->prepare($sql);
            $q->bindValue(':nom', $evenement->getNomEv());
            $q->bindValue(':description', $evenement->getDescriptionEv());
            $q->bindValue(':prix', $evenement->getPrixEv());
            $q->bindValue(':date', $evenement->getDateEv());
            $q->bindValue(':nombreDePlaces', $evenement->getNombreDePlacesEv());
            $q->bindValue(':duree', $evenement->getDureeEv());
            $q->bindValue(':heure', $evenement->getHeureEv());
            $q->bindValue(':lieu', $evenement->getLieuEv());
            $q->bindValue(':imageEv', $evenement->getImageEv());
            $q->execute();
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }

    public function updateEvenement($idEv, $evenement){
        $sql = "UPDATE evenement SET nomEv=:nom, descriptionEv=:description, prixEv=:prix, dateEv=:date, nombreDePlacesEv=:nombreDePlaces, dureeEv=:duree, heureEv=:heure, lieuEv=:lieu, imageEv=:imageEv WHERE idEv=:idEv";
        $db = config::getConnexion();
        try {
            $q = $db->prepare($sql);
            $q->bindValue(':idEv', $idEv);
            $q->bindValue(':nom', $evenement->getNomEv());
            $q->bindValue(':description', $evenement->getDescriptionEv());
            $q->bindValue(':prix', $evenement->getPrixEv());
            $q->bindValue(':date', $evenement->getDateEv());
            $q->bindValue(':nombreDePlaces', $evenement->getNombreDePlacesEv());
            $q->bindValue(':duree', $evenement->getDureeEv());
            $q->bindValue(':heure', $evenement->getHeureEv());
            $q->bindValue(':lieu', $evenement->getLieuEv());
            $q->bindValue(':imageEv', $evenement->getImageEv());
            $q->execute();
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }

    public function associateSponsor($idEv, $idSp) {
        $sql = "INSERT INTO sponsorer (idEv, idSp) VALUES (:idEv, :idSp)";
        $db = config::getConnexion();
        try {
            $q = $db->prepare($sql);
            $q->bindValue(':idEv', $idEv);
            $q->bindValue(':idSp', $idSp);
            $q->execute();
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }
    
    public function checkUserIdExists($userId) {
        $db = config::getConnexion();
        try {
            $sql = "SELECT COUNT(*) FROM user WHERE id = :userId";
            $q = $db->prepare($sql);
            $q->bindValue(':userId', $userId);
            $q->execute();
            $result = $q->fetchColumn();
            return $result > 0; // Retourne true si l'identifiant existe, sinon false
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }
    
    public function participerEvenement($idEv, $id){
        $db = config::getConnexion();
        try {
            // Vérifier si l'identifiant de l'utilisateur existe dans la base de données
            if ($this->checkUserIdExists($id)) {
                // Décrémenter le nombre de places disponibles pour l'événement dans la table evenement
                $sqlDecrement = "UPDATE evenement SET nombreDePlacesEv = nombreDePlacesEv - 1 WHERE idEv = :idEv";
                $qDecrement = $db->prepare($sqlDecrement);
                $qDecrement->bindValue(':idEv', $idEv);
                $qDecrement->execute();
        
                // Insérer une nouvelle participation dans la table participation avec l'heure actuelle
                $heureInscription = date('Y-m-d H:i:s'); // Récupérer l'heure actuelle
                $sqlInsertParticipation = "INSERT INTO participation (idEv, id, heureInscription) VALUES (:idEv, :id, :heureInscription)";
                $qInsertParticipation = $db->prepare($sqlInsertParticipation);
                $qInsertParticipation->bindValue(':idEv', $idEv);
                $qInsertParticipation->bindValue(':id', $id);
                $qInsertParticipation->bindValue(':heureInscription', $heureInscription);
                $qInsertParticipation->execute();
        
                return true; // Retourner true si la participation a été ajoutée avec succès
            } else {
                return false; // Retourner false si l'identifiant de l'utilisateur n'existe pas
            }
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }
    
    
    
    public function getEvenementById($idEv) {
        $db = config::getConnexion();
        try {
            $sql = "SELECT * FROM evenement WHERE idEv = :idEv";
            $q = $db->prepare($sql);
            $q->bindValue(':idEv', $idEv);
            $q->execute();
            return $q->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }
    
    public function listParticipantsAndEvents() {
        $db = config::getConnexion();
        try {
            $sql = "SELECT u.nom AS nomParticipant, u.prenom AS prenomParticipant, u.fonctionalite AS fonctionParticipant, u.cin AS cinParticipant, u.telephone AS telephoneParticipant, e.nomEv AS nomEvenement, e.dateEv AS dateEvenement, e.prixEv AS prixEvenement, p.heureInscription AS dateInscription
                    FROM participation p
                    INNER JOIN user u ON p.id = u.id
                    INNER JOIN evenement e ON p.idEv = e.idEv";
            $q = $db->query($sql);
            return $q->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }
    
    

}
?>
