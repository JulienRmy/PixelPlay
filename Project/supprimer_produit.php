<?php
// Vérification si l'ID du produit à supprimer est passé en paramètre
if(isset($_GET['id']) && !empty($_GET['id'])){
    // Connexion à la base de données
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "project";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("La connexion a échoué : " . $conn->connect_error);
    }

    // Préparation de la requête pour supprimer le produit
    $id_produit = $_GET['id'];
    $sql = "DELETE FROM produit WHERE produit_id = $id_produit";

    // Exécution de la requête
    if ($conn->query($sql) === TRUE) {
        echo "Le produit a été supprimé avec succès.";
    } else {
        echo "Erreur lors de la suppression du produit : " . $conn->error;
    }

    $conn->close();
} else {
    echo "L'ID du produit à supprimer n'est pas spécifié.";
}
?>