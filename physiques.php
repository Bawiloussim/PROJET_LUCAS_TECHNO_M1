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
    <link rel="stylesheet" href="styles_css/maths.css">
    <title>Page des cours - Physiques</title>

    <!-- CSS GÉNÉRAL -->
  
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="#" class="logo">Gestion des cours</a>

    <ul class="nav-links">
        <li><a href="home.php">Accueil</a></li>
        <li><a href="physiques.php" class="active">Physique</a></li>
        <li><a href="chimies.php">Chimie</a></li>
        <li><a href="mathematiques.php">Mathématiques</a></li>
    </ul>

    <div class="user-section">
        Bonjour, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
        <a href="logout.php" class="logout-btn">Déconnexion</a>
    </div>
</nav>

<!-- CONTENU -->
<div class="container">
    <h1>⚡ Cours de Physiques</h1>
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
            <td><a href="physiques/sixieme/cours/Cours6e.pdf">📘 Cours complet de la classe de 6ème</a></td>
            <td><a href="physiques/sixieme/exercices/vitesse_mouvement_exercices-1.pdf">✍️</a></td>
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
            <td><a href="physiques/cinqieme/cours/612abb95ece90cours-complet-physique-chimie-programme-5eme.pdf">📘 Cours complet de la classe de 5ème</a></td>
            <td><a href="physiques/cinqieme/exercices/physique-chimie-cahier-de-soutien-2020-5eme.pdf">✍️</a></td>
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
            <td><a href="physiques/quatrieme/cours/612abb9799d55fascicule-de-cours-de-physique-chimie-niveau-4eme.pdf">📘 Cours complet de la classe de 4ème</a></td>
            <td><a href="physiques/quatrieme/exercices/ADEM_FASCICULE_PC_4eme_v10_17.pdf">✍️</a></td>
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
            <td><a href="physiques/troisieme/cours/COURS COMPLET PC DIONE PC fascicule de sciences physiques 3ème by TEHUA.pdf">📘 Cours complet de la classe de 3ème</a></td>
            <td><a href="physiques/troisieme/exercices/annales_sciences_physiques_3e.pdf">✍️</a></td>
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
            <td>Le mouvement</td>
            <td><a href="physiques/seconde/cours/2019-Cours-physique-seconde-Partie-A-Chapitre-1-blog.pdf">📘</a></td>
            <td><a href="physiques/seconde/exercices/physique-chimie-cahier-de-soutien-2020-seconde.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>2</td>
            <td>La force</td>
            <td><a href="physiques/seconde/cours/chap2.pdf">📘</a></td>
            <td><a href="physiques/seconde/exercices/exo2ndC.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>3</td>
            <td>Tension électrique</td>
            <td><a href="physiques/seconde/cours/C9-ph-TE-TC.pdf">📘</a></td>
            <td><a href="physiques/seconde/exercices/physique-chimie-cahier-de-soutien-2020-seconde.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>4</td>
            <td>Courant électrique continu</td>
            <td><a href="physiques/seconde/cours/Cours_le_courant_continu_CAP_Prof.pdf">📘</a></td>
            <td><a href="physiques/seconde/exercices/exo2ndC.pdf">✍️</a></td>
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
            <td>Puissance et énergie électriques</td>
            <td><a href="physiques/premiere/A4/cours/6129d73656335puissance-et-energie-electriques-physiques-1ere-c-.pdf">📘</a></td>
            <td><a href="physiques/premiere/A4/exercices/Exo1S.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>2</td>
            <td>Les lentilles minces</td>
            <td><a href="physiques/premiere/A4/cours/6126880a23855les-lentilles-minces-physique-3eme.pdf">📘</a></td>
            <td><a href="physiques/premiere/A4/exercices/Exo1S.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>3</td>
            <td>Diffraction, Refraction et dispersion</td>
            <td><a href="physiques/premiere/A4/cours/physique-3-2012-refraction-dispersion-complet.pdf">📘</a></td>
            <td><a href="physiques/premiere/A4/exercices/Exo1S.pdf">✍️</a></td>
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
            <td>Puissance d'une force en mouvement</td>
            <td><a href="physiques/premiere/D/cours/06 Travail et puissance.pdf">📘</a></td>
            <td><a href="physiques/premiere/D/exercices/MEILLEURS DOC PC Cours et exo corro 1ière APC (1).pdf">✍️</a></td>
        </tr>
        <tr>
            <td>2</td>
            <td>Travail et puissance en rotation</td>
            <td><a href="physiques/premiere/D/cours/travail-et-puissance-d-une-force-cours-1.pdf">📘</a></td>
            <td><a href="physiques/premiere/D/exercices/Exo1S.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>3</td>
            <td>Energie cinétique</td>
            <td><a href="physiques/premiere/D/cours/Chapitre12_Travail_Energie_cinetique.pdf">📘</a></td>
            <td><a href="physiques/premiere/D/exercices/MEILLEURS DOC PC Cours et exo corro 1ière APC (1).pdf">✍️</a></td>
        </tr>
        <tr>
            <td>4</td>
            <td>Théorème de l'énergie mécanique</td>
            <td><a href="physiques/premiere/D/cours/1spe-chap-17-cours-poly-complete-2.pdf">📘</a></td>
            <td><a href="physiques/premiere/D/exercices/Exo1S.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>5</td>
            <td>Champ électrostatique</td>
            <td><a href="physiques/premiere/D/cours/1spe-chap-19-cours-poly-complete.pdf">📘</a></td>
            <td><a href="physiques/premiere/D/exercices/MEILLEURS DOC PC Cours et exo corro 1ière APC (1).pdf">✍️</a></td>
        </tr>
        <tr>
            <td>6</td>
            <td>Générateurs et récepteurs électriques</td>
            <td><a href="physiques/premiere/D/cours/Generateurs_et_recepteurs_electriques.pdf">📘</a></td>
            <td><a href="physiques/premiere/D/exercices/Exo1S.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>7</td>
            <td>Amplificateur opérationnel</td>
            <td><a href="physiques/premiere/D/cours/elec1-chap6.pdf">📘</a></td>
            <td><a href="physiques/premiere/D/exercices/MEILLEURS DOC PC Cours et exo corro 1ière APC (1).pdf">✍️</a></td>
        </tr>
        <tr>
            <td>8</td>
            <td>Condensateurs</td>
            <td><a href="physiques/premiere/D/cours/condensateurs.pdf">📘</a></td>
            <td><a href="physiques/premiere/D/exercices/Exo1S.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>9</td>
            <td>Diffraction, Refraction et dispersion</td>
            <td><a href="physiques/premiere/D/cours/05_2nde_p_Chapitre_5_Refraction_et_dispersion_de_la_lumiere.pdf">📘</a></td>
            <td><a href="physiques/premiere/D/exercices/MEILLEURS DOC PC Cours et exo corro 1ière APC (1).pdf">✍️</a></td>
        </tr>
        <tr>
            <td>10</td>
            <td>Les lentilles minces</td>
            <td><a href="physiques/premiere/D/cours/1spe-chap-6-cours-poly-complete.pdf">📘</a></td>
            <td><a href="physiques/premiere/D/exercices/PC_1ière_C,D&E_Cours_complet_Lycée_Numérique_Côte_d'Ivoire.pdf">✍️</a></td>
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
            <td>Loi de gravitation universelle</td>
            <td><a href="physiques/terminale/A4/cours/p4-gravitation-universelle.pdf">📘</a></td>
            <td><a href="physiques/terminale/A4/exercices/annales_sciences_physiques_tle_d.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>2</td>
            <td>Ondes et propagation</td>
            <td><a href="physiques/terminale/A4/cours/resume_ondes_sup.pdf">📘</a></td>
            <td><a href="physiques/terminale/A4/exercices/Aure TleA.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>3</td>
            <td>Niveau d'énergie</td>
            <td><a href="physiques/terminale/A4/cours/p14-niveaux-denergies-.pdf">📘</a></td>
            <td><a href="physiques/terminale/A4/exercices/physique TA4.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>4</td>
            <td>Réactions nucléaires spontanées</td>
            <td><a href="physiques/terminale/A4/cours/TleD_PHY_L18_Réactions nucléires spontanées.pdf">📘</a></td>
            <td><a href="physiques/terminale/A4/exercices/annales_sciences_physiques_tle_d.pdf">✍️</a></td>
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
            <td>Cinématique du point matériel</td>
            <td><a href="physiques/terminale/D/cours/cours-cinematik-2016-2017.pdf">📘</a></td>
            <td><a href="physiques/terminale/D/exercices/annales_sciences_physiques_tle_d.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>2</td>
            <td>Mouvement du centre d'inertie</td>
            <td><a href="physiques/terminale/D/cours/6129e5904e8d9mouvement-du-centre-d-inertie-d-un-systeme-matiere.pdf">📘</a></td>
            <td><a href="physiques/terminale/D/exercices/Annales Aurore Tle D_081326.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>3</td>
            <td>Loi de la gravitation universelle</td>
            <td><a href="physiques/terminale/D/cours/p4-gravitation-universelle.pdf">📘</a></td>
            <td><a href="physiques/terminale/D/exercices/annales_sciences_physiques_tle_d.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>4</td>
            <td>Mouvement d'un projectile</td>
            <td><a href="physiques/terminale/D/cours/06_cours_quelques_mvt_particuliers_melisso.pdf">📘</a></td>
            <td><a href="physiques/terminale/D/exercices/Annales Aurore Tle D_081326.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>5</td>
            <td>Oscillations mécaniques libres</td>
            <td><a href="physiques/terminale/D/cours/p11-oscillations-mecaniques-libres.pdf">📘</a></td>
            <td><a href="physiques/terminale/D/exercices/annales_sciences_physiques_tle_d.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>6</td>
            <td>Champ magnétique</td>
            <td><a href="physiques/terminale/D/cours/6129e5947f8f5le-champ-magnetique-cours-physique-terminale-d.pdf">📘</a></td>
            <td><a href="physiques/terminale/D/exercices/Annales Aurore Tle D_081326.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>7</td>
            <td>Mouvement dans champ magnétique</td>
            <td><a href="physiques/terminale/D/cours/A05 Mouvement dans B.pdf">📘</a></td>
            <td><a href="physiques/terminale/D/exercices/annales_sciences_physiques_tle_d.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>8</td>
            <td>Auto-induction</td>
            <td><a href="physiques/terminale/D/cours/TleC_PHY_L10_Auto induction.pdf">📘</a></td>
            <td><a href="physiques/terminale/D/exercices/Annales Aurore Tle D_081326.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>9</td>
            <td>Oscillation électrique forcée</td>
            <td><a href="physiques/terminale/D/cours/p10-oscillations-electriques-libres-et-oscillations-electriques-forcees.pdf">📘</a></td>
            <td><a href="physiques/terminale/D/exercices/annales_sciences_physiques_tle_d.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>10</td>
            <td>Circuits RL, LC, RC et RLC</td>
            <td><a href="physiques/terminale/D/cours/elect-RC-RL-RLC.pdf">📘</a></td>
            <td><a href="physiques/terminale/D/exercices/Annales Aurore Tle D_081326.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>11</td>
            <td>Niveau d'énergie</td>
            <td><a href="physiques/terminale/D/cours/p14-niveaux-denergies-.pdf">📘</a></td>
            <td><a href="physiques/terminale/D/exercices/annales_sciences_physiques_tle_d.pdf">✍️</a></td>
        </tr>
        <tr>
            <td>12</td>
            <td>Réactions nucléaires spontanées</td>
            <td><a href="physiques/terminale/D/cours/TleD_PHY_L18_Réactions nucléires spontanées.pdf">📘</a></td>
            <td><a href="physiques/terminale/D/exercices/Annales Aurore Tle D_081326.pdf">✍️</a></td>
        </tr>
    </table>

</div>

</body>
</html>
