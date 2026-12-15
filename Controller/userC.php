<?php

include __DIR__ . '/../config.php';

// Utilisez require_once pour inclure le fichier user.php
require_once __DIR__ . '/../model/user.php';


class userC{

    public function listusers(){
        // declaration 
        $sql = "SELECT * FROM user";
        $db = config::getConnexion();
        try {
            $q = $db->prepare($sql);
            $q->execute();
            $r = $q->fetchAll();
            return $r;
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }


    public function getUsersByFunctionality() {
        // Connexion à la base de données
        $db = config::getConnexion();

        // Préparer la requête SQL pour récupérer les utilisateurs par fonctionnalité
        $query = "SELECT fonctionalite, COUNT(*) as count FROM user GROUP BY fonctionalite";
        try {
        // Exécuter la requête
        $stmt = $db->query($query);

        // Récupérer les résultats
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fermer la connexion à la base de données
        $db = null;

        return $results;
    } catch (Exception $e) {
        die('Erreur : '.$e->getMessage());
    }
    }


    public function chercheruser($id) {
        // Préparez la requête SQL pour rechercher l'utilisateur par ID
        $query = "SELECT * FROM user WHERE id = :id";
        $db = config::getConnexion();
        try {
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
        return $user; // Retourne l'utilisateur trouvé ou NULL s'il n'existe pas
    } catch (Exception $e) {
        die('Erreur : '.$e->getMessage());
    }
    }
    

   // Méthode pour trier les utilisateurs par nom
   public function trierUtilisateursParNom() {
    // Implémentez la logique de tri des utilisateurs en utilisant PDO
    $query = "SELECT * FROM user ORDER BY nom ASC";
    $db = config::getConnexion();
    try {
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $result;
} catch (Exception $e) {
    die('Erreur : '.$e->getMessage());
}
}

public function bloqueUser($userId) {
    
        // Connexion à la base de données
        $db = config::getConnexion();

        // Requête SQL pour mettre à jour l'utilisateur en le bloquant
        $sql = "UPDATE user SET bloque = 1 WHERE id = :id";
        try {
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':id', $userId);
        $stmt->execute();

        // Retourner vrai si la mise à jour s'est bien déroulée
        return true;
    } catch(PDOException $e) {
        // Gérer les erreurs PDO ici
        echo "Erreur : " . $e->getMessage();
        // Retourner faux en cas d'erreur
        return false;
    }
}

public function debloqueUser($userId) {
    
    // Connexion à la base de données
    $db = config::getConnexion();

    // Requête SQL pour mettre à jour l'utilisateur en le bloquant
    $sql = "UPDATE user SET bloque = 0 WHERE id = :id";
    try {
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':id', $userId);
    $stmt->execute();

    // Retourner vrai si la mise à jour s'est bien déroulée
    return true;
} catch(PDOException $e) {
    // Gérer les erreurs PDO ici
    echo "Erreur : " . $e->getMessage();
    // Retourner faux en cas d'erreur
    return false;
}
}


public function accepteruser($userId) {
    
    // Connexion à la base de données
    $db = config::getConnexion();

    // Requête SQL pour mettre à jour l'utilisateur en le bloquant
    $sql = "UPDATE user SET accept = 1  WHERE id = :id";
    try {
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':id', $userId);
    $stmt->execute();

    // Retourner vrai si la mise à jour s'est bien déroulée
    return true;
} catch(PDOException $e) {
    // Gérer les erreurs PDO ici
    echo "Erreur : " . $e->getMessage();
    // Retourner faux en cas d'erreur
    return false;
}
}

    
    

    public function selectuser($id){
        $sql = "SELECT * FROM user WHERE id=:id";
        $db = config::getConnexion();
        try {
            $q = $db->prepare($sql);
            $q->bindValue(':id',$id);
            $q->execute();
            $r = $q->fetch();
            return $r;
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }




    


    public function getuser($id) {
        try {
            $sql = "SELECT * FROM user WHERE id = :id";
            $db = config::getConnexion();
            $query = $db->prepare($sql);
            $query->bindParam(':id', $id); // Utilisez ':id' au lieu de '1'
            $query->execute();
            return $query->fetch();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }


    public function verify_userforgetpassword($email, $telephone) {
        $db = config::getConnexion();
    
        $query = "SELECT * FROM user WHERE email = :email AND telephone = :telephone";
        try {
            $stmt = $db->prepare($query);
    
            // Liez les valeurs
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':telephone', $telephone);
    
            // Exécutez la requête
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            return $user;
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }
    
    

    public function deleteuser($id){
        $sql = "DELETE FROM user WHERE id=$id";
        $db = config::getConnexion();
        try {
            $q = $db->prepare($sql);
            $q->execute();
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }

    public function adduser($user){
        $sql = "INSERT INTO user (`id`, `nom`, `prenom`, `email`, `mdp`, `niveau`, `fonctionalite`, `cin` ,`telephone`) VALUES (null, :nom, :prenom, :email, :mdp, :niveau, :fonctionalite, :cin, :telephone)";

        $db = config::getConnexion();
        try {
            $q = $db->prepare($sql);

            // méthode : bindParam
            // $lname = $user->getnom();
            // $q->bindParam(':nom',$nom);

            // valeurs passée à travers le param
           $q->bindValue(':nom',$user->getnom());
            $q->bindValue(':prenom',$user->getprenom());
            $q->bindValue(':email',$user->getemail());
            $q->bindValue(':mdp',$user->getmdp());
            $q->bindValue(':niveau',$user->getniveau());
           $q->bindValue(':fonctionalite',$user->getfonctionalite());
            $q->bindValue(':cin',$user->getcin());
            $q->bindValue(':telephone',$user->gettelephone());

            $q->execute();

        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }

    public function updateuser($id, $user) {
        $sql = "UPDATE user SET nom=:nom, prenom=:prenom, email=:email, mdp=:mdp, niveau=:niveau, fonctionalite=:fonctionalite, cin=:cin ,telephone=:telephone WHERE id=:id";
        $db = config::getConnexion();
        try {
            $q = $db->prepare($sql);
    
            $q->bindValue(':id', $id);
            $q->bindValue(':nom', $user->getnom());
            $q->bindValue(':prenom', $user->getprenom());
            $q->bindValue(':email', $user->getemail());
            $q->bindValue(':mdp', $user->getmdp());
            $q->bindValue(':niveau', $user->getniveau());
            $q->bindValue(':fonctionalite', $user->getfonctionalite());
            $q->bindValue(':cin', $user->getcin());
            $q->bindValue(':telephone', $user->gettelephone());
            $q->execute();
    
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }


    function verify_userback($email, $password){
        // Requête pour sélectionner l'utilisateur par email, mot de passe et fonctionalite Administrateur
        $sql = "SELECT * FROM user WHERE email=:email AND mdp=:mdp AND fonctionalite='Administrateur' AND accept=1 AND bloque=0";
    
        $db = config::getConnexion();
        
        try {
            $q = $db->prepare($sql);
            $q->bindValue(':email', $email);
            $q->bindValue(':mdp', $password); // Le mot de passe est déjà haché lorsqu'il est passé à cette fonction
            
            $q->execute();
            
            // Récupération de l'utilisateur
            $user = $q->fetch(PDO::FETCH_ASSOC);
            
            // Vérification de l'existence de l'utilisateur et de sa fonctionalite
            if ($user) {
                // L'utilisateur est trouvé et a la fonctionalite Administrateur
                return $user;
            } else {
                // L'utilisateur n'est pas trouvé ou n'a pas la fonctionalite Administrateur
                return false;
            }
        } catch (PDOException $e) {
            // Gestion des erreurs PDO
            die('Erreur : '.$e->getMessage());
        }
    }

    
    
    public function verify_user($email, $password){
        // Requête pour sélectionner l'utilisateur par email et mot de passe
        $sql = "SELECT * FROM user WHERE email=:email AND mdp=:mdp AND bloque=0 AND accept=1";
        
        $db = config::getConnexion();
        
        try {
            $q = $db->prepare($sql);
            $q->bindValue(':email', $email);
            $q->bindValue(':mdp', $password); // Le mot de passe est déjà haché lorsqu'il est passé à cette fonction
            
            $q->execute();
            
            // Récupération de l'utilisateur
            $user = $q->fetch(PDO::FETCH_ASSOC);
            
            // Vérification de l'existence de l'utilisateur
            if ($user) {
                // L'utilisateur est trouvé
                return $user;
            } else {
                // L'utilisateur n'est pas trouvé
                return false;
            }
        } catch (PDOException $e) {
            // Gestion des erreurs PDO
            die('Erreur : '.$e->getMessage());
        }
    }
    
    public function updatePassword($email, $newPassword) {
        // Connexion à la base de données (remplacez les valeurs par celles de votre configuration)
        $db = config::getConnexion();
    
        // Utilisation de déclarations préparées pour empêcher les injections SQL
        $sql = "UPDATE user SET mdp = :password WHERE email = :email";
        try {
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':password', $newPassword);
            $stmt->bindParam(':email', $email);
    
            // Exécution de la requête
            $stmt->execute();
    
            return true;
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }
    
    public function getUserByEmailAndPhone($email, $phone) {
        $db = config::getConnexion();
    
        $query = "SELECT * FROM user WHERE email = :email AND telephone = :phone";
        try {
            $stmt = $db->prepare($query); 
    
            // Liez les valeurs
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':phone', $phone);
    
            // Exécutez la requête
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            return $user;
        } catch (Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }
    
}
?>