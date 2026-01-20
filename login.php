<?php
require_once 'config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // Validation
    if(empty($username) || empty($password)) {
        header("Location: index.php?error=Tous les champs sont requis");
        exit();
    }
    
    try {
        // Rechercher l'utilisateur par username ou email
        $query = "SELECT id, username, email, password FROM users 
                  WHERE username = :username OR email = :email";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['username' => $username, 'email' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($user && password_verify($password, $user['password'])) {
            // Connexion réussie
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            
            // Redirection vers la page d'accueil
            header("Location: home.php");
            exit();
        } else {
            header("Location: index.php?error=Identifiants incorrects");
            exit();
        }
    } catch(PDOException $e) {
        header("Location: index.php?error=Erreur système");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>