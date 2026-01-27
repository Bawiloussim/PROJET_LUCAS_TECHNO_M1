<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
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
    <link rel="stylesheet" href="styles_css/chimies.css">
    <title>Page des cours - Chimie</title>

    <!-- CSS GÉNÉRAL -->
  
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="#" class="logo">Gestion des cours</a>

    <ul class="nav-links">
        <li><a href="home.php">Accueil</a></li>
        <li><a href="physiques.php">Physique</a></li>
        <li><a href="chimies.php" class="active">Chimie</a></li>
        <li><a href="mathematiques.php">Mathématiques</a></li>
    </ul>

    <div class="user-section">
        Bonjour, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
        <a href="logout.php" class="logout-btn">Déconnexion</a>
    </div>
</nav>

<!-- CONTENU -->
<div class="container">
    <h1>⚛️ Cours de Chimie</h1>
    <p class="subtitle">Sélectionnez le chapitre, l'exercice ou le corrigé</p>

    <!-- =================== 6e =================== -->
    <h2 class="classe-title">Classe de 6<sup>ème</sup></h2>
    <table class="table-cours">
        <tr>
            <th>N°</th>
            <th>Chapitre</th>
            <th>Cours</th>
            <th>Exercices</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Quelques combustions vives</td>
            <td><a href="chimies/sixieme/cours/cours_de_quelques_combustions_vives.pdf">📘</a></td>
            <td><a href="chimies/sixieme/exercices/exo1.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>2</td>
            <td>La pollution de l'air</td>
            <td><a href="chimies/sixieme/cours/cours_de_la_pollution_de_l_air.pdf">📘</a></td>
            <td><a href="chimies/sixieme/exercices/exo2.pdf">✍️</a></td>
        </tr>
    </table>

    <!-- =================== 5e =================== -->
    <h2 class="classe-title">Classe de 5<sup>ème</sup></h2>
    <table class="table-cours">
        <tr>
            <th>N°</th>
            <th>Chapitre</th>
            <th>Cours</th>
            <th>Exercices</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Les différents types de mélange</td>
            <td><a href="chimies/cinquieme/cours/cours1.pdf">📘</a></td>
            <td><a href="chimies/cinquieme/exercices/exo1.pdf">✍️</a></td>
        </tr>

<tr>
            <td>2</td>
            <td>Les Atomes</td>
            <td><a href="chimies/cinquieme/cours/cours2.pdf">📘</a></td>
            <td><a href="chimies/cinquieme/exercices/exo2.pdf">✍️</a></td>
        </tr>

        
<tr>
            <td>3</td>
            <td>Les molécules</td>
            <td><a href="chimies/cinquieme/cours/cours3.pdf">📘</a></td>
            <td><a href="chimies/cinquieme/exercices/exo3.pdf">✍️</a></td>
        </tr>



    </table>

    <!-- =================== 4e =================== -->
    <h2 class="classe-title">Classe de 4<sup>ème</sup></h2>
    <table class="table-cours">
        <tr>
            <th>N°</th>
            <th>Chapitre</th>
            <th>Cours</th>
            <th>Exercices</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Structure de la matière</td>
            <td><a href="chimies/quatrieme/cours/cours1.pdf">📘</a></td>
            <td><a href="chimies/quatrieme/exercices/exo1.pdf">✍️</a></td>
        </tr>
<tr>
    <td>2</td>
    <td>Les ions</td>
    <td><a href="chimies/quatrieme/cours/cours2.pdf">📘</a></td>
    <td><a href="chimies/quatrieme/exercices/exo2.pdf">✍️</a></td>
</tr>
        </tr>
<tr>
    <td>3</td>
    <td>Les Propriétés Physiques et Mécaniques de Certains Métaux Usuels</td>
    <td><a href="chimies/quatrieme/cours/cours3.pdf">📘</a></td>
    <td><a href="chimies/quatrieme/exercices/exo3.pdf">✍️</a></td>
</tr>
>

<tr>
            <td>4</td>
            <td>Les hydrocarbures</td>
            <td><a href="chimies/quatrieme/cours/cours4.pdf">📘</a></td>
            <td><a href="chimies/quatrieme/exercices/exo2.pdf">✍️</a></td>
        </tr>

    </table>

    <!-- =================== 3e =================== -->
    <h2 class="classe-title">Classe de 3<sup>ème</sup></h2>
    <table class="table-cours">
        <tr>
            <th>N°</th>
            <th>Chapitre</th>
            <th>Cours</th>
            <th>Exercices</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Réactions chimiques</td>
            <td><a href="chimies/troisieme/cours/cours1.pdf">📘</a></td>
            <td><a href="chimies/troisieme/exercices/exo1.pdf">✍️</a></td>
        </tr>

<tr>
    <td>2</td>
    <td>Action des acides sur les métaux</td>
    <td><a href="chimies/troisieme/cours/cours2.pdf">📘</a></td>
    <td><a href="chimies/troisieme/exercices/exo2.pdf">✍️</a></td>
</tr>

<tr>
    <td>3</td>
    <td>Identification des ions</td>
    <td><a href="chimies/troisieme/cours/cours3.pdf">📘</a></td>
    <td><a href="chimies/troisieme/exercices/exo3.pdf">✍️</a></td>
</tr>

<tr>
    <td>4</td>
    <td>Électrolyse des solutions</td>
    <td><a href="chimies/troisieme/cours/cours4.pdf">📘</a></td>
    <td><a href="chimies/troisieme/exercices/exo4.pdf">✍️</a></td>
</tr>

<tr>
    <td>5</td>
    <td>Solution ionique et solution non-ionique</td>
    <td><a href="chimies/troisieme/cours/cours7.pdf">📘</a></td>
    <td><a href="chimies/troisieme/exercices/exo7.pdf">✍️</a></td>
</tr>

<tr>
    <td>6</td>
    <td>Les hydrocarbures</td>
    <td><a href="chimies/troisieme/cours/cours6.pdf">📘</a></td>
    <td><a href="chimies/troisieme/exercices/exo6.pdf">✍️</a></td>
</tr>

<tr>
    <td>7</td>
    <td>La réaction de polymérisation</td>
    <td><a href="chimies/troisieme/cours/cours7.pdf">📘</a></td>
    <td><a href="chimies/troisieme/exercices/exo7.pdf">✍️</a></td>
</tr>


    </table>

    
    <!-- =================== 2nde =================== -->
    <h2 class="classe-title">Classe de 2<sup>nde</sup></h2>
    <table class="table-cours">
        <tr>
            <th>N°</th>
            <th>Chapitre</th>
            <th>Cours</th>
            <th>Exercices</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Réactions chimiques</td>
            <td><a href="chimies/troisieme/cours/cours1.pdf">📘</a></td>
            <td><a href="chimies/troisieme/exercices/exo1.pdf">✍️</a></td>
        </tr>
    </table>



    
    <!-- =================== 1ere =================== -->
    <h2 class="classe-title">Classe de 1<sup>ère</sup></h2>
    <table class="table-cours">
        <tr>
            <th>N°</th>
            <th>Chapitre</th>
            <th>Cours</th>
            <th>Exercices</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Réactions chimiques</td>
            <td><a href="chimies/troisieme/cours/cours1.pdf">📘</a></td>
            <td><a href="chimies/troisieme/exercices/exo1.pdf">✍️</a></td>
        </tr>




        
    </table>



    
    <!-- =================== Tle =================== -->
    <h2 class="classe-title">Classe de T<sup>le</sup></h2>
    <table class="table-cours">
        <tr>
            <th>N°</th>
            <th>Chapitre</th>
            <th>Cours</th>
            <th>Exercices</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Réactions chimiques</td>
            <td><a href="chimies/troisieme/cours/cours1.pdf">📘</a></td>
            <td><a href="chimies/troisieme/exercices/exo1.pdf">✍️</a></td>
        </tr>
    </table>

</div>

</body>
</html>
