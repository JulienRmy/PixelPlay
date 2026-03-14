<?php
include_once("config.php");
// Vérifier si les données du formulaire ont été soumises
session_destroy();

    // Une fois la déconnexion réussie, rediriger l'utilisateur vers la page de connexion
    header("Location: login.php");
    exit();
?>