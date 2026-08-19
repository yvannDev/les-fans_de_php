<?php

session_start();
require('actions/database.php');

//Validation du formulaire
if(isset($_POST['envoyer'])){

    //Vérifier si l'user a bien complété tous les champs
    if(!empty($_POST['user-pseudo']) AND !empty($_POST['motdepasse'])){
        
        //Les données de l'user
        $user_pseudo = htmlspecialchars($_POST['user-pseudo']);
        $user_password = htmlspecialchars($_POST['motdepasse']);

        //Vérifier si l'utilisateur existe (si le pseudo est correct)
        $checkIfUserExists = $db->prepare('SELECT * FROM lyban WHERE pseudo = ?' );
        $checkIfUserExists->execute(array($user_pseudo));

        if($checkIfUserExists->rowCount() > 0){
            
            //Récupérer les données de l'utilisateur
            $usersInfos = $checkIfUserExists->fetch();

            //Vérifier si le mot de passe est correct
            if(password_verify($user_password, $usersInfos['mdp'])){
                //Authentifier l'utilisateur sur le site et récupérer ses données dans des variables globales sessions
                $_SESSION['auth'] = true;
                $_SESSION['id'] = $usersInfos['id'];
                $_SESSION['last-name'] = $usersInfos['nom'];
                $_SESSION['first-name'] = $usersInfos['prenom'];
                $_SESSION['user-pseudo'] = $usersInfos['pseudo'];
                $_SESSION['email-adress'] = $usersInfos['email'];

                //Rediriger l'utilisateur vers la page d'accueil
                header('Location: mySite.php');
    
            }else{
                $errorMsg = "Votre mot de passe est incorrect  vous faites erreuR...";
            }

        }else{
            $errorMsg = "Votre pseudo est incorrect vous faites erreuR...";
        }

    }else{
        $errorMsg = "Veuillez compléter tous les champs...";
    }

}
