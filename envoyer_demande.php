<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles_css/envoyer_demande.css">
</head>
<body>
    <form method="post" action="traitement_envoyer_demande.php">
        <div class="container">
            <div class="entete">
                <h3>RÉPUBLIQUE TOGOLAISE</h3>
                <h5>MINISTÈRE CHARGÉ DE LA SÉCURITÉ</h5>
                <h3>CARTE NATIONALE D'IDENTITÉ</h3>
            </div>
            <div class="donnees">
                <input type="text" id="numero" name="numero" placeholder="Numéro">
                <input type="text" id="nom" name="nom" placeholder="Nom">
                <input type="text" id="prenom" name="prenom" placeholder="Prénom">
                <input type="text" id="nele" name="nele" placeholder="Né le">
                <input type="text" id="lieu" name="lieu" placeholder="À">
                <input type="text" id="profession" name="profession" placeholder="Profession">
                <input type="text" id="faitle" name="faitle" placeholder="Fait le">
                <input type="text" id="expirele" name="expirele" placeholder="Expire le">         
            </div>        
            <div class="boutons">
                <button type="reset" id="annulerBtn">Annuler</button>
                <button type="submit" id="connecterBtn">Envoyer</button>
            </div>
        </div>
    </form>
    <!-- <script src="script.js"></script> -->
    
</body>
</html>