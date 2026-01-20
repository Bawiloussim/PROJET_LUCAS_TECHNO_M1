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
    <link rel="stylesheet" href="styles_css/maths_css.css">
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
            <h1>Bienvenue sur la page des cours de mathématiques</h1>
            <p class="subtitle">Sélectionner le chapitre ou l'exercice à étudier ou à traiter</p>            
            <div class="stats">
                <!-- Les classes du collèges -->
                <div class="stat-card">            
                    <!-- Classe de 6ème -->        
                    <span class="stat-number">Classe de 6<sup>ème</sup></span> 
                    <span class="stat-number-title-cours">Cours</span>
                    <ol>    
                        <li><span class="stat-label"> <a href="mathematiques/6e/cours/cours_math_6eme.pdf">Cours complet de la classe de 6ème</a></span></li> 
                    </ol>

                    <span class="stat-number-title-exo">Exercices</span>
                    <ul>    
                        <li><span class="stat-label"> <a href="mathematiques/6e/exercices/exercices_mathematiques_college_6e.pdf">Exercices complet de la classe de 6ème</a></span></li>
                    </ul>
                </div>
                    <!-- Classe de 5ème -->
                <div class="stat-card">
                    <span class="stat-number">Classe de 5<sup>ème</sup></span>
                    <span class="stat-number-title-cours">Cours</span>
                    <ol>    
                        <li><span class="stat-label"> <a href="mathematiques/5e/cours/SYN.EN.TO.MATH 5ème.pdf">Cours complet de la classe de 5ème</a></span></li> 
                        

                    </ol>

                    <span class="stat-number-title-exo">Exercices</span>
                    <ul>    
                        <li><span class="stat-label"> <a href="mathematiques/5e/exercices/Anale Cinquième En Poche maths.pdf">Exercices complet de la classe de 5ème</a></span></li> 
                        
                    </ul>
                </div>
                <!-- Classe de 4ème -->
                <div class="stat-card">
                    <span class="stat-number">Classe de 4<sup>ème</sup></span>
                    <span class="stat-number-title-cours">Cours</span>
                    <ol>    
                        <li><span class="stat-label"> <a href="mathematiques/4e/cours/SYN.EN.TO MATH  4ème.pdf">Cours complet de la classe de 4ème</a></span></li> 

                    </ol>

                    <span class="stat-number-title-exo">Exercices</span>
                    <ul>    
                        <li><span class="stat-label"> <a href="mathematiques/4e/exercices/Anale Quatrième en Poche Maths.pdf">Exercices complet de la classe de 4ème</a></span></li>
                    </ul>
                </div>
                <!-- Classe de 3ème -->
                <div class="stat-card">
                    <span class="stat-number">Classe de 3<sup>ème</sup></span>
                    <span class="stat-number-title-cours">Cours</span>
                    <ol>    
                        <li><span class="stat-label"> <a href="mathematiques/3e/cours/SYN.EN.TO.MATH 3ème.pdf">Cours complet de la classe de 3ème</a></span></li> 
                        
                    </ol>

                    <span class="stat-number-title-exo">Exercices</span>
                    <ul>    
                        <li><span class="stat-label"> <a href="mathematiques/3e/exercices/Anale BEPC en Poche Maths 3ème.pdf">Exercices complet de la classe de 3ème</a></span></li> 
                        
                    </ul>
                </div>

                <!-- Les classes du lycée -->
                <div class="stat-card">
                    <span class="stat-number">Classe de Seconde</span>
                    <div class="series-container">
                        <div class="serie a4">
                            <span class="serie-title">Série A4</span>
                            <span class="stat-number-title-cours">Cours</span>
                            <ol>
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/Maths 2C_L2_ENSEMBLE DES NOMBRES REELS.pdf">Nombres réels et Activités numériques</a></span></li>
                                <!-- <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/">Dénombrement</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/">Calcul litéral</a></span></li> -->
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/Maths 2C_L4_GENERALITES SUR LES  FONCTIONS FINAL (Réparé).pdf">Généralirés sur les fonctions</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/Maths 2C_L13_Etude de fonctions élémentaires.pdf">Etude de fonctions numériques usuelles</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/Maths 2C_L11_Equation et inequation dans IR.pdf">Equations et Inéquations dans IR</a></span></li>
                                <!-- <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/">Equations et Inéquations linéaires dans IR<sup>2</a></span></li> -->
                            </ol>
                            <span class="stat-number-title-exo">Exercices</span>
                            <ul>
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/">Nombres réels et Activités numériques</a></span></li>

                            </ul>
                        </div>
                        <div class="serie d">
                            <span class="serie-title">Série D</span>
                            <span class="stat-number-title-cours">Cours</span>
                            <ol>
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/Maths 2C_L2_ENSEMBLE DES NOMBRES REELS.pdf">Calculs dans IR</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/Maths 2C_L5_Droites et plans dans lespace ..pdf">Positions relatives des droites et plans de l'espace</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/Maths 2C_L5_Droites et plans dans lespace ..pdf">Etude du parallélogramme</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/Maths 2C_L4_GENERALITES SUR LES  FONCTIONS FINAL (Réparé).pdf">Généralités sur les fonctions</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/Maths 2C_L7_Angles inscrits.pdf">Angles inscrits non orientés et polygones réguliers</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/Maths 2C_L1_VECTEURS ET POINTS DU PLAN.pdf">Vecteurs du plan</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/Maths 2C_L13_Etude de fonctions élémentaires.pdf">Etudes de fonctions numériques usuelles</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/Maths 2C_L8_Angle orienté et trigonometrie.pdf">Angles orintés et trigonométrie</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/Maths 2C_L6_Fonctions polynomes et fonctions rationnelles.pdf">Polynomes et fractions rationnelles</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/Maths 2C_L10_Produit scalaire.pdf">Produit scalaire</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/Maths 2C_L11_Equation et inequation dans IR.pdf">Equations et inéquations dans IR</a></span></li>
                                <!-- <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours">Droites et cercles</a></span></li> -->
                                <!-- <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours">Systèmes linéaires dans IR<sup>2</sup> et dans IR<sup>3</sup></a></span></li> -->
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/Maths 2C_L12_Homothétie.pdf">Homothétie</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/Maths 2C_L9_Statistiques.pdf">Statistiques</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/cours/Maths 2C_L14_Rotations.pdf">Isométries du plan: translation, symétries et rotations</a></span></li>
                            </ol>
                            <span class="stat-number-title-exo">Exercices</span>
                            <ul>
                                <!-- <li><span class="stat-label"> <a href="mathematiques/2ndes/D/exercices/CIAM 2nde SM _Compressed.pdf">CIAM 2nde CD</a></span></li> -->
                                <!-- <li><span class="stat-label"> <a href="mathematiques/2ndes/D/exercices/K°2 2CD.pdf">K°2 2CD</a></span></li> -->
                                <li><span class="stat-label"> <a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">situation problème 2ndeC</a></span></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- CLASSE DE PREMIÈRE - avec séries A4 et D -->
                <div class="stat-card">
                    <span class="stat-number">Classe de Première</span>
                    <div class="series-container">
                        <div class="serie a4">
                            <span class="serie-title">Série A4</span>
                            <span class="stat-number-title-cours">Cours</span>
                            <ol>
                                <li><span class="stat-label"> <a href="mathematiques/1eres/A4/cours/1A-Maths leçon-01 Equation et inéquation.pdf">Equations et Inéquations dqns IR</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/1eres/A4/cours/1A-Maths leçon-03 GENERALITES SUR LES FONCTIONS.pdf">Généralités sur les fonctions</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/1eres/A4/cours/1A-Maths leçon-02 dénombrement.pdf">Dénombrement</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/1eres/A4/cours/1A-Maths leçon-06 Statistique.pdf">Statistiques à une variable</a></span></li>
                                <!-- <li><span class="stat-label"> <a href="mathematiques/1eres/A4/cours/">Limites d'une fonction</a></span></li> -->
                                <li><span class="stat-label"> <a href="mathematiques/1eres/A4/cours/1A-Maths leçon-04 DERIVABILITE ET ETUDE DE FONCTIONS.pdf">Dérivée et étude de fonctions</a></span></li>
                                <!-- <li><span class="stat-label"> <a href="mathematiques/1eres/A4/cours/">Suites numériques</a></span></li> -->
                            </ol>
                            <span class="stat-number-title-exo">Exercices</span>
                            <ul>
                                <!-- <li><span class="stat-label"> <a href="mathematiques/1eres/A4/exercices/td 1ère A4 fonction .pdf">TD sur les fonctions</a></span></li> -->
                                <!-- <li><span class="stat-label"> <a href="mathematiques/1eres/A4/exercices/PYRAMIDE 1ereA.pdf">Collection PYRAMIDE 1èreA4</a></span></li> -->
                                <!-- <li><span class="stat-label"> <a href="mathematiques/1eres/A4/exercices/CIAM PREMIÈRE L_Compressed.pdf(partagecelebrale.blogspot.com)-1.pdf">CIAM 1èreA4</a></span></li> -->
                                <li><span class="stat-label"> <a href="mathematiques/1eres/A4/exercices/TD maths 1er A4.pdf.PDF.pdf">Traveaux dirigés 1</a></span></li>
                            </ul>
                        </div>
                        <div class="serie d">
                            <span class="serie-title">Série D</span>
                            <span class="stat-number-title-cours">Cours</span>
                            <ol>
                                <li><span class="stat-label"> <a href="mathematiques/1eres/D/cours/1C Maths leçon 01 Equations et inéquations2.pdf">Equations - Inéquations du second degré dans IR</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/1eres/D/cours/1C Maths leçon 13 SYSTEMES LINEAIRES.pdf">Systèmes linéaires dans IR<sup>2</sup> et dqns IR<sup>3</sup></a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/1eres/D/cours/1C Maths leçon 02 BARYCENTRE.pdf">Barycentre</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/1eres/D/cours/1C Maths leçon 03 Généralités sur les fonctions.pdf">Fonctions numériques d'une variable réelle</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/1eres/D/cours/1C Maths Leçon 06 Angles orientés et trigonométrie.pdf">Angles orintés - trigonométrie</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/1eres/D/cours/1C Maths leçon 08 Composée de transformations du plan.pdf">Homothétie</a></span></li>
                                <!-- <li><span class="stat-label"> <a href="mathematiques/premieres/D/cours">Isométries</a></span></li> -->
                                <li><span class="stat-label"> <a href="mathematiques/1eres/D/cours/1C Maths leçon 05 LIMITE ET CONTINUITE.pdf">Limites et continuité</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/1eres/D/cours/1C Maths leçon 11 Etude et Représentation Graphique de Fonction OKok.pdf">Etude de fonctions</a></span></li>
                                <!-- <li><span class="stat-label"> <a href="mathematiques/premieres/D/cours">Similitudes</a></span></li> -->
                                <li><span class="stat-label"> <a href="mathematiques/1eres/D/cours/1C Maths leçon 15 SUITES NUMERIQUES.pdf">Suites numériques</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/1eres/D/cours/1C Maths leçon 12 Orthogonalité dans lespace.pdf">Etude d'horthogonalité</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/1eres/D/cours/1C Maths leçon 17  STATISTIQUE.pdf">Statistiques double</a></span></li>
                                <!-- <li><span class="stat-label"> <a href="mathematiques/premieres/D/cours">Droites et cercles</a></span></li> -->
                                <li><span class="stat-label"> <a href="mathematiques/1eres/D/cours/1C Maths leçon 10 PROBABILITES.pdf">Dénombrement - probabilité</a></span></li>
                            </ol>
                            <span class="stat-number-title-exo">Exercices</span>
                            <ul>
                                <li><span class="stat-label"> <a href="mathematiques/1eres/D/exercices/BAC1 TOGO .pdf">BAC1 de 2000 à 2020</a></span></li>
                                <!-- <li><span class="stat-label"> <a href="mathematiques/1eres/D/exercices/TD DE MATHEMATIQUES 1ÈRE D.pdf">CIAM SE 1ERE D</a></span></li> -->
                                <!-- <li><span class="stat-label"> <a href="mathematiques/1eres/D/exercices/EZO 1D Algèbre et Données.pdf"></a></span></li> -->
                                 <li><span class="stat-label"> <a href="mathematiques/1eres/D/exercices/TD DE MATHEMATIQUES 1ÈRE D.pdf">TD DE MATHEMATIQUES 1ÈRE D</a></span></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- CLASSE DE TERMINALE - avec séries A4 et D -->
                <div class="stat-card">
                    <span class="stat-number">Classe de Terminale</span>
                    <div class="series-container">
                        <div class="serie a4">
                            <span class="serie-title">Série A4</span>
                            <span class="stat-number-title-cours">Cours</span>
                            <ol>
                                <li><span class="stat-label"> <a href="mathematiques/Tles/A4/cours/TA Maths leçon 01 fonctions polynôme et fonctions rationnelles.pdf">Etude de fonctions</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/Tles/A4/cours/TA Maths leçon 02 Probabilité.pdf">probabilité</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/Tles/A4/cours/TA Maths leçon 03 fonction logarithme neperien.pdf">Fonctions logarithme népérien</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/Tles/A4/cours/TA-Maths-06 Statistiques  D200523.pdf">Statistiques à deux variables</a></span></li>
                                <li><span class="stat-label"> <a href="mathematiques/Tles/A4/cours/TA-Maths-05 Fonction exponnentielle  D200501.pdf">Fonction exponentielle népérienne</a></span></li>
                                <!-- <li><span class="stat-label"> <a href="mathematiques/Tles/A4/cours/">Echantillonnqge</a></span></li> -->
                                <li><span class="stat-label"> <a href="mathematiques/Tles/A4/cours/TA Maths leçon 05 Suites numériques.pdf">Suites numériques</a></span></li>
                            </ol>
                            <span class="stat-number-title-exo">Exercices</span>
                            <ul>
                                <li><span class="stat-label"> <a href="mathematiques/Tles/A4/exercices/EPREUVES_TleA4 pdf-1.pdf">Epreuves de terminale A4</a></span></li>
                                <!-- <li><span class="stat-label"> <a href="mathematiques/Tles/A4/exercices">probabilité</a></span></li> -->
                                
                            </ul>
                        </div>
                        <div class="serie d">
                            <span class="serie-title">Série D</span>
                            <span class="stat-number-title-cours">Cours</span>
                            <ol>
                                <li><span class="stat-label"><a href="mathematiques/Tles/D/cours/TC Maths leçon 01 Limite et continuité.pdf">Compléments sur les limites, la continuité</a></span></li>
                                <li><span class="stat-label"><a href="mathematiques/Tles/D/cours/TC Maths leçon 04 DERIVABILITE ET ETUDE DE FONCTIONS.pdf">Dérivation et Etude de fonctions </a></span></li>
                                <li><span class="stat-label"><a href="mathematiques/Tles/D/cours/TC Maths leçon 09 Nombres complexes.pdf">Nombres complexes</a></span></li>
                                <li><span class="stat-label"><a href="mathematiques/Tles/D/cours/TC_Maths_lecon_13_Nombres_complexes_et_geometrie_du_plan.pdf">Nombres complexes et Géométrie</a></span></li>
                                <li><span class="stat-label"><a href="mathematiques/Tles/D/cours/TC Maths leçon 08 FONCTIONS LOGARITHMES.pdf">Fonctions logarithmes</a></span></li>
                                <li><span class="stat-label"><a href="mathematiques/Tles/D/cours/TC Maths leçon 10 Fonction exponentielle et fonction puissance.pdf">Fonctions exponentielle et puissances</a></span></li>
                                <li><span class="stat-label"><a href="mathematiques/Tles/D/cours/TC Maths leçon 16 Similitudes directes.pdf">Similitudes</a></span></li>
                                <li><span class="stat-label"><a href="mathematiques/Tles/D/cours/TC Maths leçon 17 Probabilité.pdf">Probabilités</a></span></li>
                                <li><span class="stat-label"><a href="mathematiques/Tles/D/cours/TC Maths leçon 15 Calcul intégral.pdf">Primitives - Calcul intégral</a></span></li>
                                <li><span class="stat-label"><a href="mathematiques/Tles/D/cours/TC Maths leçon 18 Equations différentielles.pdf">Equations différentielles</a></span></li>
                                <li><span class="stat-label"><a href="mathematiques/Tles/D/cours/Geometrie_de_espace.pdf">Géométrie Analytique de l'espace</a></span></li>
                                <!-- <li><span class="stat-label"> <a href="/mathematiques/cours/terminales/D/">Notions de théorie des graphes</a></span></li> -->
                            </ol>
                            <span class="stat-number-title-exo">Exercices</span>
                            <ul>
                                <li><span class="stat-label"><a href="mathematiques/Tles/D/exercices/Annale maths Le génie Tle série D.pdf">Annale le génie Tle D</a></span></li>
                                <li><span class="stat-label"><a href="mathematiques/Tles/D/exercices/BAC D TOGO DE 2000 A 2020.pdf">BAC2 200-2020</a></span></li>
                                <li><span class="stat-label"><a href="mathematiques/Tles/D/exercices/LES_NOMBRES_COMPLEXES.pdf">Exercices sur les nombres complexes</a></span></li>
                                <li><span class="stat-label"><a href="mathematiques/Tles/D/exercices/Mats TD. Collection SONON  .pdf">Collection SONON Tle D</a></span></li>
                                <li><span class="stat-label"><a href="mathematiques/Tles/D/exercices/proba D  maths togo 2006-2021.pdf">BAC2 2006-2021</a></span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>