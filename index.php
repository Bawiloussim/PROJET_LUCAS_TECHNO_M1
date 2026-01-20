<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="styles_css/index_css.css">
</head>
<body>
    <div class="login-container">
        <h2>Connexion</h2>        
        <?php if(isset($_GET['error'])): ?>
        <div class="error">
            <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
        <?php endif; ?>        
        <?php if(isset($_GET['success'])): ?>
        <div class="success">
            <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
        <?php endif; ?>        
        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="username">Nom d'utilisateur ou Email:</label>
                <input type="text" id="username" name="username">
            </div>            
            <div class="form-group">
                <label for="password">Mot de passe:</label>
                <input type="password" id="password" name="password">
            </div>            
            <button type="submit">Se connecter</button>
        </form>        
        <div class="register-link">
            <p>Pas de compte ? <a href="register.php">S'inscrire</a></p>
        </div>
    </div>
</body>
</html>