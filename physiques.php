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
    <title>Page des cours</title>
    <link rel="stylesheet" href="styles_css/physique/physiques_css.css">
     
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
            <h1>Bienvenue sur la page des cours de physiques</h1>
            <p class="subtitle">Sélectionner le chapitre ou l'exercice à étudier ou à traiter</p>            
            <div class="stats">
                <div class="stat-card">                    
                    <span class="stat-number">Classe de 6<sup>ème</sup></span> 
                    <span class="stat-number-title-cours">Cours</span>
                    <ol>    
                        <li><span class="stat-label"> <a href="physiques/sixieme/cours/cours_la_matiere_dans_tous_ses_etats.pdf">Les états de la matière</a><!-- <a href="physiques/sixieme/cours/v2.mp4">🎞️</a> --></span></li> 
                        <li><span class="stat-label"> <a href="cours/Technologies web - Cours.pdf">Les changements de l'état de l'eau</a></span></li> 
                        <li><span class="stat-label"> <a href="cours/Technologies web - Cours.pdf">Les grandeurs physiques - Volume-masse-température</a></span></li> 
                       
                        <li><span class="stat-label"> <a href="cours/Technologies web - Cours.pdf">Les états de la matière</a></span></li> 
                        <li><span class="stat-label"> <a href="cours/Technologies web - Cours.pdf">Les changements de l'état de l'eau</a></span></li> 
                        <li><span class="stat-label"> <a href="cours/Technologies web - Cours.pdf">Les grandeurs physiques - Volume-masse-température</a></span></li> 
                        <!-- À complèter avec les chapitres de physiques -->    
                    </ol>

                    <span class="stat-number-title-exo">Exercices</span>
                    <ul>    
                        <li><span class="stat-label"> <a href="cours/Technologies web - Cours.pdf">Les états de la matière</a></span></li> 
                        <li><span class="stat-label"> <a href="cours/Technologies web - Cours.pdf">Les changements de l'état de l'eau</a></span></li> 
                        <li><span class="stat-label"> <a href="cours/Technologies web - Cours.pdf">Les grandeurs physiques - Volume-masse-température</a></span></li> 
                       
                        <li><span class="stat-label"> <a href="cours/Technologies web - Cours.pdf">Les états de la matière</a></span></li> 
                        <li><span class="stat-label"> <a href="cours/Technologies web - Cours.pdf">Les changements de l'état de l'eau</a></span></li> 
                        <li><span class="stat-label"> <a href="cours/Technologies web - Cours.pdf">Les grandeurs physiques - Volume-masse-température</a></span></li> 
                        <!-- À modifier et à complèter avec les exercices de chaque chapitres de cours -->    
                    </ul>

                </div>

                <div class="stat-card">
                    <span class="stat-number">Classe de 5<sup>ème</sup></span>
                    <span class="stat-label">Tâches terminées</span>
                    <span class="stat-label"> <a href="cours/Technologies web - Cours.pdf">1</a></span>
                </div>
                <div class="stat-card">
                    <span class="stat-number">Classe de 4<sup>ème</sup></span>
                    <span class="stat-label">Notifications</span>
                    <span class="stat-label"> <a href="cours/Technologies web - Cours.pdf">1</a></span>
                </div>
                <div class="stat-card">
                    <span class="stat-number">Classe de 3<sup>ème</sup></span>
                    <span class="stat-label">Satisfaction</span>
                </div>

                <div class="stat-card">
                    <span class="stat-number">Classe de seconde</span>
                    <span class="stat-label">Tâches terminées</span>
                    <span class="stat-label"> <a href="cours/Technologies web - Cours.pdf">1</a></span>
                </div>
                <div class="stat-card">
                    <span class="stat-number">Classe de première</span>
                    <span class="stat-label">Notifications</span>
                    <span class="stat-label"> <a href="cours/Technologies web - Cours.pdf">1</a></span>
                </div>
                <div class="stat-card">
                    <span class="stat-number">Classe de Terminale</span>
                    <span class="stat-label">Satisfaction</span>
                </div>


            </div>
            
            
        </div>
    </div>
</body>
</html>