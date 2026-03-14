<?php
// Démarrer la session 
include_once("../php/config.php");
// Vérifier si les données du formulaire ont été soumises
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $email = $_POST["email"];
    $password = $_POST["password"];

   // Connexion à la base de données
    global $db;
   // Préparer la requête SQL pour récupérer le mot de passe hashé de l'utilisateur
    $command=$db->prepare("SELECT user_id,password, nom, prenom, email, type, rib, entreprise  FROM user WHERE email='$email'");
    $command->execute();
    $result = $command->get_result();;


   // Vérifier si des résultats ont été renvoyés
    if ($result->num_rows == 1) {
        // Récupérer le mot de passe hashé depuis les résultats de la requête
        $row = $result->fetch_assoc();
        $user_id = $row['user_id'];
        $hashed_password = $row['password'];
        $nom = $row['nom'];
        $prenom = $row['prenom'];
        $email = $row['email'];
        $type = $row['type'];
        $rib = $row['rib'];
        $entreprise = $row['entreprise'];


       // Vérifier si le mot de passe fourni correspond au mot de passe hashé
        if (password_verify($password, $hashed_password)) {
            // Authentification réussie, rediriger l'utilisateur vers une page sécurisée
            $_SESSION['user_id']=$user_id;
            $_SESSION['nom']=$nom;
            $_SESSION['prenom']=$prenom;
            $_SESSION['email']=$email;
            $_SESSION['type']=$type;
            $_SESSION['rib']=$rib;
            $_SESSION['entreprise']=$entreprise;
            header("Location: ../php/panier.php");
            exit();
        } else {
            // Authentification échouée, rediriger l'utilisateur vers la page de connexion avec un message d'erreur
            header("Location: ../php/login.php?erreur=1");
            exit();
        }
    } else {
        // Authentification échouée, rediriger l'utilisateur vers la page de connexion avec un message d'erreur
        header("Location: ../php/login.php?erreur=2");
        exit();
    }


   // Fermer la connexion à la base de données
    $mysqli->close();
} else {
    // Si les données du formulaire n'ont pas été soumises, rediriger l'utilisateur vers la page de connexion
    header("Location: ../php/login.php");
    exit();
}
?>