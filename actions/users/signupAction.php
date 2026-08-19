<?php
session_start();
require('actions/database.php');

//Validation du formulaire
if(isset($_POST['envoyer'])){

    //Vérifier si l'user a bien complété tous les champs
    if(!empty($_POST['user-pseudo']) AND !empty($_POST['first-name']) AND !empty($_POST['last-name']) AND !empty($_POST['email-adress']) AND !empty($_POST['motdepasse'])){
        
        //Les données de l'user
        $user_pseudo = htmlspecialchars($_POST['user-pseudo']);
        $user_lastname = htmlspecialchars($_POST['last-name']);
        $user_firstname = htmlspecialchars($_POST['first-name']);
        $email_adress = htmlspecialchars($_POST['email-adress']);
        $user_password = password_hash($_POST['motdepasse'], PASSWORD_DEFAULT);

        //Vérifier si l'utilisateur existe déjà sur le site
        $checkIfUserAlreadyExists = $db->prepare('SELECT pseudo FROM lyban WHERE pseudo = ?');
        $checkIfUserAlreadyExists->execute(array($user_pseudo));

        if($checkIfUserAlreadyExists->rowCount() == 0){
            
            //Insérer l'utilisateur dans la bdd
            $insertUserOnWebsite = $db->prepare('INSERT INTO lyban(pseudo, nom, prenom, email, mdp)VALUES(?, ?, ?, ?, ?)');
            $insertUserOnWebsite->execute(array($user_pseudo, $user_lastname, $user_firstname, $email_adress, $user_password));

            //Récupérer les informations de l'utilisateur
            $getInfosOfThisUserReq = $db->prepare('SELECT id, pseudo, nom, prenom FROM lyban WHERE nom = ? AND prenom = ? AND pseudo = ? AND email = ?');
            $getInfosOfThisUserReq->execute(array($user_lastname, $user_firstname,$email_adress, $user_pseudo));

            $usersInfos = $getInfosOfThisUserReq->fetch();

            // Authentifier l'utilisateur sur le site et récupérer ses données dans des variables globales sessions
            $_SESSION['auth'] = true;
            $_SESSION['id'] = $usersInfos['id'];
            $_SESSION['last-name'] = $usersInfos['nom'];
            $_SESSION['first-name'] = $usersInfos['prenom'];
            $_SESSION['user-pseudo'] = $usersInfos['pseudo'];
            $_SESSION['email-adress'] = $usersInfos['email'];

            //Rediriger l'utilisateur vers la page d'accueil
            header('Location: login.php');

        }else{
            $errorMsg = "L'utilisateur existe déjà sur le site";
        }

    }else{
        $errorMsg = "Veuillez compléter tous les champs svp...";
    }

}