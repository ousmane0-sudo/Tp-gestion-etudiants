<?php // Fichier : login.php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Gestion des étudiants</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; display: flex; min-height: 100vh; }
        .formulaire { width: 420px; padding: 60px 40px; background: white; }
        .bienvenue { flex: 1; padding: 60px; color: white; background: linear-gradient(135deg, #1f4e79, #4a90c2);
                     display: flex; flex-direction: column; justify-content: center; }
        input { width: 100%; padding: 14px; margin: 6px 0 20px; border: 1px solid #ccc; border-radius: 8px; }
        button { width: 100%; padding: 15px; background: #1f4e79; color: white; border: none; border-radius: 8px; }
        nav { position: absolute; top: 20px; right: 30px; }
        nav a { color: white; margin-left: 20px; }
    </style>
</head>
<body>
    <nav><a href="login.php">Connexion</a><a href="logout.php">Déconnexion</a></nav>
    <div class="formulaire">
        <h1>Connexion</h1>
        <p>Accédez à la gestion des étudiants</p>
        <form method="post">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" required>
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
            <button type="submit">Se connecter</button>
        </form>
    </div>
    <div class="bienvenue">
        <h2>Bienvenue dans votre espace de gestion</h2>
        <p>Gérez les étudiants, les filières et les niveaux.</p>
    </div>
</body>
</html>
