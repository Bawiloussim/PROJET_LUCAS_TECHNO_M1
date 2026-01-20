<?php
session_start();

// Vérifier si l'utilisateur est connecté
if(!isset($_SESSION['user_id'])) {
    header("Location: index.php?error=Veuillez vous connecter");
    exit();
}

// Inclure la configuration
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'accueil</title>
    <link rel="stylesheet" href="styles_css/home_css.css">
     
</head>
<body>
    <nav class="navbar">
        <a href="#" class="logo">Gestion de ...</a>        
        <!-- Liens de navigation -->
        <ul class="nav-links" id="navLinks">
            <li><a href="home.php" class="active">Accueil</a></li>
            <li><a href="physiques.php" class="active">Physiques</a></li>
            <li><a href="chimies.php" class="active">Chimies</a></li>
            <li><a href="mathematiques.php" class="active">Mathématiques</a></li>                       
        </ul>        
        <div class="user-section">
            <div class="user-info">
                <span class="welcome">Bonjour, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
                <a href="logout.php" class="logout-btn">Déconnexion</a>
            </div>
        </div>
    </nav>
    <div class="container">
        <div class="dashboard">
            <h1>Bienvenue sur votre Tableau de Bord</h1>
            <p class="subtitle">Gérez vos données et activités depuis cette interface</p>            
            <div class="stats">
                <div class="stat-card">
                    <span class="stat-number">42</span>
                    <span class="stat-label">Projets actifs</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number">128</span>
                    <span class="stat-label">Tâches terminées</span>
                </div>
                <div class="stat-card">
                    <span class="stat-number">24</span>
                    <span class="stat-label">Notifications</span>
                    <span class="stat-label"> <a href="cours/Technologies web - Cours.pdf">1</a></span>
                </div>
                <div class="stat-card">
                    <span class="stat-number">95%</span>
                    <span class="stat-label">Satisfaction</span>
                </div>
            </div>
            
            <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid #eee;">
                <h3>Informations du compte</h3>
                <p><strong>Nom d'utilisateur:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
                <p><strong>ID utilisateur:</strong> <?php echo htmlspecialchars($_SESSION['user_id']); ?></p>
            </div>
        </div>
    </div>
</body>
</html>