<?php

// Configuration de la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "LUCAS";

   

  try {
    
    
    // Connexion à la base de données avec PDO
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   
    // Vérifier si le formulaire a été soumis
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Récupération et sécurisation des données
        $numero = htmlspecialchars($_POST['numero']);
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $nele = htmlspecialchars($_POST['nele']);
        $lieu = htmlspecialchars($_POST['lieu']);
        $profession = htmlspecialchars($_POST['profession']);
        $faitle = htmlspecialchars($_POST['faitle']);
        $expirele = htmlspecialchars($_POST['expirele']);

        // Préparation de la requête SQL
        $sql = "INSERT INTO personnes (numero, nom, prenom, ne_le, lieu, profession, fait_le, expire_le) 
                VALUES (:numero, :nom, :prenom, :nele, :lieu, :profession, :faitle, :expirele)";
      
        $stmt = $conn->prepare($sql);
        
        // Liaison des paramètres
        $stmt->bindParam(':numero', $numero);
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':prenom', $prenom);
        $stmt->bindParam(':nele', $nele);
        $stmt->bindParam(':lieu', $lieu);
        $stmt->bindParam(':profession', $profession);
        $stmt->bindParam(':faitle', $faitle);
        $stmt->bindParam(':expirele', $expirele);
          
        // Exécution de la requête pour envoyer les données dans la base
        if ($stmt->execute()) {
            echo "Enregistrement réussi !";
             header("Location: home.php");
            exit();
        } else {
            echo "Erreur lors de l'enregistrement.";
        } 
    } 
   
} catch(PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}

// Fermeture de la connexion
$conn = null; 

?>