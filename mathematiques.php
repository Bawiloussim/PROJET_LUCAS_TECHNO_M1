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
    <link rel="stylesheet" href="styles_css/maths.css">
    <title>Page des cours - Mathématiques</title>

    <!-- CSS GÉNÉRAL -->
   
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="#" class="logo">Gestion des cours</a>

    <ul class="nav-links">
        <li><a href="home.php">Accueil</a></li>
        <li><a href="physiques.php">Physique</a></li>
        <li><a href="chimies.php">Chimie</a></li>
        <li><a href="mathematiques.php" class="active">Mathématiques</a></li>
    </ul>

    <div class="user-section">
        Bonjour, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
        <a href="logout.php" class="logout-btn">Déconnexion</a>
    </div>
</nav>

<!-- CONTENU -->
<div class="container">
    <h1>📐 Cours de Mathématiques</h1>
    <p class="subtitle">Sélectionnez le chapitre ou le cours à étudier</p>            
    <!-- =================== 6e =================== -->
    <h2 class="classe-title">Classe de 6<sup>ème</sup></h2>
    <table class="table-cours">
        <tr>
            <th>N°</th>
            <th>Cours</th>
            <th>Exercices</th>
        </tr>
        <tr>
            <td>1</td>
            <td><a href="mathematiques/6e/cours/cours_math_6eme.pdf">📘 Cours complet de la classe de 6ème</a></td>
            <td><a href="mathematiques/6e/exercices/exercices_mathematiques_college_6e.pdf">✍️</a></td>
        </tr>
    </table>

    <!-- =================== 5e =================== -->
    <h2 class="classe-title">Classe de 5<sup>ème</sup></h2>
    <table class="table-cours">
        <tr>
            <th>N°</th>
            <th>Cours</th>
            <th>Exercices</th>
        </tr>
        <tr>
            <td>1</td>
            <td><a href="mathematiques/5e/cours/SYN.EN.TO.MATH 5ème.pdf">📘 Cours complet de la classe de 5ème</a></td>
            <td><a href="mathematiques/5e/exercices/Anale Cinquième En Poche maths.pdf">✍️</a></td>
        </tr>
    </table>

    <!-- =================== 4e =================== -->
    <h2 class="classe-title">Classe de 4<sup>ème</sup></h2>
    <table class="table-cours">
        <tr>
            <th>N°</th>
            <th>Cours</th>
            <th>Exercices</th>
        </tr>
        <tr>
            <td>1</td>
            <td><a href="mathematiques/4e/cours/SYN.EN.TO MATH  4ème.pdf">📘 Cours complet de la classe de 4ème</a></td>
            <td><a href="mathematiques/4e/exercices/Anale Quatrième en Poche Maths.pdf">✍️</a></td>
        </tr>
    </table>

    <!-- =================== 3e =================== -->
    <h2 class="classe-title">Classe de 3<sup>ème</sup></h2>
    <table class="table-cours">
        <tr>
            <th>N°</th>
            <th>Cours</th>
            <th>Exercices</th>
        </tr>
        <tr>
            <td>1</td>
            <td><a href="mathematiques/3e/cours/SYN.EN.TO.MATH 3ème.pdf">📘 Cours complet de la classe de 3ème</a></td>
            <td><a href="mathematiques/3e/exercices/Anale BEPC en Poche Maths 3ème.pdf">✍️</a></td>
        </tr>
    </table>

    <!-- =================== Seconde =================== -->
    <h2 class="classe-title">Classe de Seconde</h2>

    <h3 class="serie-subtitle">Série A4</h3>
    <table class="table-cours">
        <tr>
            <th>N°</th>
            <th>Chapitre</th>
            <th>Cours</th>
            <th>Exercices</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Nombres réels et Activités numériques</td>
            <td><a href="mathematiques/2ndes/D/cours/Maths 2C_L2_ENSEMBLE DES NOMBRES REELS.pdf">📘</a></td>
            <td><a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>2</td>
            <td>Généralités sur les fonctions</td>
            <td><a href="mathematiques/2ndes/D/cours/Maths 2C_L4_GENERALITES SUR LES  FONCTIONS FINAL (Réparé).pdf">📘</a></td>
            <td><a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>3</td>
            <td>Etude de fonctions numériques usuelles</td>
            <td><a href="mathematiques/2ndes/D/cours/Maths 2C_L13_Etude de fonctions élémentaires.pdf">📘</a></td>
            <td><a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>4</td>
            <td>Equations et Inéquations dans IR</td>
            <td><a href="mathematiques/2ndes/D/cours/Maths 2C_L11_Equation et inequation dans IR.pdf">📘</a></td>
            <td><a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">✍️</a></td>
        </tr>
    </table>

    <h3 class="serie-subtitle">Série D</h3>
    <table class="table-cours">
        <tr>
            <th>N°</th>
            <th>Chapitre</th>
            <th>Cours</th>
            <th>Exercices</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Calculs dans IR</td>
            <td><a href="mathematiques/2ndes/D/cours/Maths 2C_L2_ENSEMBLE DES NOMBRES REELS.pdf">📘</a></td>
            <td><a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>2</td>
            <td>Positions relatives des droites et plans de l'espace</td>
            <td><a href="mathematiques/2ndes/D/cours/Maths 2C_L5_Droites et plans dans lespace ..pdf">📘</a></td>
            <td><a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>3</td>
            <td>Etude du parallélogramme</td>
            <td><a href="mathematiques/2ndes/D/cours/Maths 2C_L5_Droites et plans dans lespace ..pdf">📘</a></td>
            <td><a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>4</td>
            <td>Généralités sur les fonctions</td>
            <td><a href="mathematiques/2ndes/D/cours/Maths 2C_L4_GENERALITES SUR LES  FONCTIONS FINAL (Réparé).pdf">📘</a></td>
            <td><a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>5</td>
            <td>Angles inscrits non orientés et polygones réguliers</td>
            <td><a href="mathematiques/2ndes/D/cours/Maths 2C_L7_Angles inscrits.pdf">📘</a></td>
            <td><a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>6</td>
            <td>Vecteurs du plan</td>
            <td><a href="mathematiques/2ndes/D/cours/Maths 2C_L1_VECTEURS ET POINTS DU PLAN.pdf">📘</a></td>
            <td><a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>7</td>
            <td>Etudes de fonctions numériques usuelles</td>
            <td><a href="mathematiques/2ndes/D/cours/Maths 2C_L13_Etude de fonctions élémentaires.pdf">📘</a></td>
            <td><a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>8</td>
            <td>Angles orientés et trigonométrie</td>
            <td><a href="mathematiques/2ndes/D/cours/Maths 2C_L8_Angle orienté et trigonometrie.pdf">📘</a></td>
            <td><a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>9</td>
            <td>Polynômes et fractions rationnelles</td>
            <td><a href="mathematiques/2ndes/D/cours/Maths 2C_L6_Fonctions polynomes et fonctions rationnelles.pdf">📘</a></td>
            <td><a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>10</td>
            <td>Produit scalaire</td>
            <td><a href="mathematiques/2ndes/D/cours/Maths 2C_L10_Produit scalaire.pdf">📘</a></td>
            <td><a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>11</td>
            <td>Equations et inéquations dans IR</td>
            <td><a href="mathematiques/2ndes/D/cours/Maths 2C_L11_Equation et inequation dans IR.pdf">📘</a></td>
            <td><a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>12</td>
            <td>Homothétie</td>
            <td><a href="mathematiques/2ndes/D/cours/Maths 2C_L12_Homothétie.pdf">📘</a></td>
            <td><a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>13</td>
            <td>Statistiques</td>
            <td><a href="mathematiques/2ndes/D/cours/Maths 2C_L9_Statistiques.pdf">📘</a></td>
            <td><a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>14</td>
            <td>Isométries du plan: translation, symétries et rotations</td>
            <td><a href="mathematiques/2ndes/D/cours/Maths 2C_L14_Rotations.pdf">📘</a></td>
            <td><a href="mathematiques/2ndes/D/exercices/situation problème 2ndeC.pdf">✍️</a></td>
        </tr>
    </table>

    <!-- =================== Première =================== -->
    <h2 class="classe-title">Classe de Première</h2>

    <h3 class="serie-subtitle">Série A4</h3>
    <table class="table-cours">
        <tr>
            <th>N°</th>
            <th>Chapitre</th>
            <th>Cours</th>
            <th>Exercices</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Equations et Inéquations dans IR</td>
            <td><a href="mathematiques/1eres/A4/cours/1A-Maths leçon-01 Equation et inéquation.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/A4/exercices/TD maths 1er A4.pdf.PDF.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>2</td>
            <td>Dénombrement</td>
            <td><a href="mathematiques/1eres/A4/cours/1A-Maths leçon-02 dénombrement.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/A4/exercices/TD maths 1er A4.pdf.PDF.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>3</td>
            <td>Généralités sur les fonctions</td>
            <td><a href="mathematiques/1eres/A4/cours/1A-Maths leçon-03 GENERALITES SUR LES FONCTIONS.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/A4/exercices/TD maths 1er A4.pdf.PDF.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>4</td>
            <td>Dérivée et étude de fonctions</td>
            <td><a href="mathematiques/1eres/A4/cours/1A-Maths leçon-04 DERIVABILITE ET ETUDE DE FONCTIONS.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/A4/exercices/TD maths 1er A4.pdf.PDF.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>5</td>
            <td>Statistiques à une variable</td>
            <td><a href="mathematiques/1eres/A4/cours/1A-Maths leçon-06 Statistique.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/A4/exercices/TD maths 1er A4.pdf.PDF.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>6</td>
            <td>Systèmes linéaires</td>
            <td><a href="mathematiques/1eres/A4/cours/1A-Maths leçon-07 SYSTEMES LINEAIRES.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/A4/exercices/TD maths 1er A4.pdf.PDF.pdf">✍️</a></td>
        </tr>
    </table>

    <h3 class="serie-subtitle">Série D</h3>
    <table class="table-cours">
        <tr>
            <th>N°</th>
            <th>Chapitre</th>
            <th>Cours</th>
            <th>Exercices</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Equations - Inéquations du second degré dans IR</td>
            <td><a href="mathematiques/1eres/D/cours/1C Maths leçon 01 Equations et inéquations2.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/D/exercices/TD DE MATHEMATIQUES 1ÈRE D.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>2</td>
            <td>Barycentre</td>
            <td><a href="mathematiques/1eres/D/cours/1C Maths leçon 02 BARYCENTRE.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/D/exercices/TD DE MATHEMATIQUES 1ÈRE D.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>3</td>
            <td>Fonctions numériques d'une variable réelle</td>
            <td><a href="mathematiques/1eres/D/cours/1C Maths leçon 03 Généralités sur les fonctions.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/D/exercices/TD DE MATHEMATIQUES 1ÈRE D.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>4</td>
            <td>Dénombrement</td>
            <td><a href="mathematiques/1eres/D/cours/1C Maths leçon 04 Dénombrement.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/D/exercices/TD DE MATHEMATIQUES 1ÈRE D.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>5</td>
            <td>Limites et continuité</td>
            <td><a href="mathematiques/1eres/D/cours/1C Maths leçon 05 LIMITE ET CONTINUITE.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/D/exercices/TD DE MATHEMATIQUES 1ÈRE D.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>6</td>
            <td>Angles orientés et trigonométrie</td>
            <td><a href="mathematiques/1eres/D/cours/1C Maths Leçon 06 Angles orientés et trigonométrie.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/D/exercices/TD DE MATHEMATIQUES 1ÈRE D.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>7</td>
            <td>Limites et continuité (suite)</td>
            <td><a href="mathematiques/1eres/D/cours/1C Maths leçon 07 EXTENTION DE LA NOTION DE LIMITE.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/D/exercices/TD DE MATHEMATIQUES 1ÈRE D.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>8</td>
            <td>Homothétie</td>
            <td><a href="mathematiques/1eres/D/cours/1C Maths leçon 08 Composée de transformations du plan.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/D/exercices/TD DE MATHEMATIQUES 1ÈRE D.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>9</td>
            <td>Dérivation</td>
            <td><a href="mathematiques/1eres/D/cours/1C Maths leçon 09 DERIVATION.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/D/exercices/TD DE MATHEMATIQUES 1ÈRE D.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>10</td>
            <td>Probabilités</td>
            <td><a href="mathematiques/1eres/D/cours/1C Maths leçon 10 PROBABILITES.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/D/exercices/TD DE MATHEMATIQUES 1ÈRE D.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>11</td>
            <td>Etude et représentation graphique de fonction</td>
            <td><a href="mathematiques/1eres/D/cours/1C Maths leçon 11 Etude et Représentation Graphique de Fonction OKok.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/D/exercices/TD DE MATHEMATIQUES 1ÈRE D.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>12</td>
            <td>Orthogonalité dans l'espace</td>
            <td><a href="mathematiques/1eres/D/cours/1C Maths leçon 12 Orthogonalité dans lespace.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/D/exercices/TD DE MATHEMATIQUES 1ÈRE D.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>13</td>
            <td>Systèmes linéaires</td>
            <td><a href="mathematiques/1eres/D/cours/1C Maths leçon 13 SYSTEMES LINEAIRES.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/D/exercices/TD DE MATHEMATIQUES 1ÈRE D.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>14</td>
            <td>Suites numériques</td>
            <td><a href="mathematiques/1eres/D/cours/1C Maths leçon 15 SUITES NUMERIQUES.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/D/exercices/BAC1 TOGO .pdf">✍️</a></td>
        </tr>
        <tr>
            <td>15</td>
            <td>Vecteurs de l'espace</td>
            <td><a href="mathematiques/1eres/D/cours/1C Maths leçon 16  VECTEURS DE LESPACE.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/D/exercices/BAC1 TOGO .pdf">✍️</a></td>
        </tr>
        <tr>
            <td>16</td>
            <td>Statistique</td>
            <td><a href="mathematiques/1eres/D/cours/1C Maths leçon 17  STATISTIQUE.pdf">📘</a></td>
            <td><a href="mathematiques/1eres/D/exercices/BAC1 TOGO .pdf">✍️</a></td>
        </tr>
    </table>

    <!-- =================== Terminale =================== -->
    <h2 class="classe-title">Classe de Terminale</h2>

    <h3 class="serie-subtitle">Série A4</h3>
    <table class="table-cours">
        <tr>
            <th>N°</th>
            <th>Chapitre</th>
            <th>Cours</th>
            <th>Exercices</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Fonctions polynôme et fonctions rationnelles</td>
            <td><a href="mathematiques/Tles/A4/cours/TA Maths leçon 01 fonctions polynôme et fonctions rationnelles.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/A4/exercices/EPREUVES_TleA4 pdf-1.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>2</td>
            <td>Probabilité</td>
            <td><a href="mathematiques/Tles/A4/cours/TA Maths leçon 02 Probabilité.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/A4/exercices/EPREUVES_TleA4 pdf-1.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>3</td>
            <td>Fonction logarithme népérien</td>
            <td><a href="mathematiques/Tles/A4/cours/TA Maths leçon 03 fonction logarithme neperien.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/A4/exercices/EPREUVES_TleA4 pdf-1.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>4</td>
            <td>Fonction exponentielle népérienne</td>
            <td><a href="mathematiques/Tles/A4/cours/TA-Maths-05 Fonction exponnentielle  D200501.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/A4/exercices/EPREUVES_TleA4 pdf-1.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>5</td>
            <td>Suites numériques</td>
            <td><a href="mathematiques/Tles/A4/cours/TA Maths leçon 05 Suites numériques.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/A4/exercices/EPREUVES_TleA4 pdf-1.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>6</td>
            <td>Systèmes linéaires</td>
            <td><a href="mathematiques/Tles/A4/cours/TA Maths leçon 07 Systèmes linéaires.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/A4/exercices/EPREUVES_TleA4 pdf-1.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>7</td>
            <td>Primitives et Calcul intégral</td>
            <td><a href="mathematiques/Tles/A4/cours/TA Maths leçon 08 Primitives et Calcul integral.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/A4/exercices/EPREUVES_TleA4 pdf-1.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>8</td>
            <td>Statistiques à deux variables</td>
            <td><a href="mathematiques/Tles/A4/cours/TA-Maths-06 Statistiques  D200523.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/A4/exercices/EPREUVES_TleA4 pdf-1.pdf">✍️</a></td>
        </tr>
    </table>

    <h3 class="serie-subtitle">Série D</h3>
    <table class="table-cours">
        <tr>
            <th>N°</th>
            <th>Chapitre</th>
            <th>Cours</th>
            <th>Exercices</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Limites et continuité</td>
            <td><a href="mathematiques/Tles/D/cours/TC Maths leçon 01 Limite et continuité.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/D/exercices/BAC D TOGO DE 2000 A 2020.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>2</td>
            <td>Barycentre</td>
            <td><a href="mathematiques/Tles/D/cours/TC Maths leçon 02 Barycentre.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/D/exercices/BAC D TOGO DE 2000 A 2020.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>3</td>
            <td>Divisibilité dans Z</td>
            <td><a href="mathematiques/Tles/D/cours/TC Maths leçon 03 Divisibilité dans  Z.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/D/exercices/BAC D TOGO DE 2000 A 2020.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>4</td>
            <td>Dérivabilité et étude de fonctions</td>
            <td><a href="mathematiques/Tles/D/cours/TC Maths leçon 04 DERIVABILITE ET ETUDE DE FONCTIONS.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/D/exercices/BAC D TOGO DE 2000 A 2020.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>5</td>
            <td>Géométrie analytique de l'espace</td>
            <td><a href="mathematiques/Tles/D/cours/TC Maths leçon 05 Géometrie analytique de lespace.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/D/exercices/BAC D TOGO DE 2000 A 2020.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>6</td>
            <td>Primitives</td>
            <td><a href="mathematiques/Tles/D/cours/TC Maths leçon 06 PRIMITIVES.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/D/exercices/BAC D TOGO DE 2000 A 2020.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>7</td>
            <td>Fonctions logarithmes</td>
            <td><a href="mathematiques/Tles/D/cours/TC Maths leçon 08 FONCTIONS LOGARITHMES.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/D/exercices/BAC D TOGO DE 2000 A 2020.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>8</td>
            <td>Nombres complexes</td>
            <td><a href="mathematiques/Tles/D/cours/TC Maths leçon 09 Nombres complexes.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/D/exercices/LES_NOMBRES_COMPLEXES.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>9</td>
            <td>Fonction exponentielle et fonction puissance</td>
            <td><a href="mathematiques/Tles/D/cours/TC Maths leçon 10 Fonction exponentielle et fonction puissance.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/D/exercices/BAC D TOGO DE 2000 A 2020.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>10</td>
            <td>Suites numériques</td>
            <td><a href="mathematiques/Tles/D/cours/TC Maths leçon 12 Suites numériques.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/D/exercices/proba D  maths togo 2006-2021.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>11</td>
            <td>Nombres complexes et géométrie du plan</td>
            <td><a href="mathematiques/Tles/D/cours/TC_Maths_lecon_13_Nombres_complexes_et_geometrie_du_plan.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/D/exercices/LES_NOMBRES_COMPLEXES.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>12</td>
            <td>Isométrie du plan</td>
            <td><a href="mathematiques/Tles/D/cours/TC Maths leçon 14 isometrie du plan.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/D/exercices/Annale maths Le génie Tle série D.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>13</td>
            <td>Calcul intégral</td>
            <td><a href="mathematiques/Tles/D/cours/TC Maths leçon 15 Calcul intégral.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/D/exercices/BAC D TOGO DE 2000 A 2020.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>14</td>
            <td>Similitudes directes</td>
            <td><a href="mathematiques/Tles/D/cours/TC Maths leçon 16 Similitudes directes.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/D/exercices/Mats TD. Collection SONON  .pdf">✍️</a></td>
        </tr>
        <tr>
            <td>15</td>
            <td>Probabilité</td>
            <td><a href="mathematiques/Tles/D/cours/TC Maths leçon 17 Probabilité.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/D/exercices/proba D  maths togo 2006-2021.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>16</td>
            <td>Équations différentielles</td>
            <td><a href="mathematiques/Tles/D/cours/TC Maths leçon 18 Equations différentielles.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/D/exercices/BAC D TOGO DE 2000 A 2020.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>17</td>
            <td>Statistiques</td>
            <td><a href="mathematiques/Tles/D/cours/TC Maths leçon 19 Statistiques.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/D/exercices/BAC D TOGO DE 2000 A 2020.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>18</td>
            <td>Géométrie de l'espace</td>
            <td><a href="mathematiques/Tles/D/cours/Geometrie_de_espace.pdf">📘</a></td>
            <td><a href="mathematiques/Tles/D/exercices/Annale maths Le génie Tle série D.pdf">✍️</a></td>
        </tr>
    </table>
</div>
</body>
</html>