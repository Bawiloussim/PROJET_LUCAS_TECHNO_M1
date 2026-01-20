<?php
// Simple, safe file lister for course folders
// Usage: file_list.php?dir=mathematiques/premieres/A4/cours
session_start();

// Base directory inside the project
$base = realpath(__DIR__);

if(!isset($_GET['dir'])){
    echo "Répertoire non spécifié.";
    exit;
}

$dir = $_GET['dir'];
// sanitize: remove null bytes and any ../
$dir = str_replace("\0", '', $dir);
$dir = preg_replace('#(\.{2,}/)|\\#', '', $dir);

$full = realpath($base . DIRECTORY_SEPARATOR . $dir);
if($full === false || strpos($full, $base) !== 0){
    http_response_code(400);
    echo "Chemin invalide.";
    exit;
}

if(!is_dir($full)){
    http_response_code(404);
    echo "Répertoire introuvable.";
    exit;
}

// read files
$files = array_values(array_diff(scandir($full), array('.', '..')));

?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Liste des fichiers</title>
  <style>body{font-family:Arial,Helvetica,sans-serif;padding:18px;} ul{line-height:1.6}</style>
</head>
<body>
  <h1>Fichiers dans: <?php echo htmlspecialchars($dir); ?></h1>
  <ul>
    <?php foreach($files as $f):
        $path = $dir . '/' . $f;
        $rel = htmlspecialchars($path);
        $label = htmlspecialchars($f);
        // only show files (not directories)
        if(is_file($full . DIRECTORY_SEPARATOR . $f)){
            echo "<li><a href=\"/TP7/{$rel}\">{$label}</a></li>\n";
        } else {
            echo "<li>(dir) {$label}</li>\n";
        }
    endforeach; ?>
  </ul>
  <p><a href="mathematiques.php">Retour</a></p>
</body>
</html>
