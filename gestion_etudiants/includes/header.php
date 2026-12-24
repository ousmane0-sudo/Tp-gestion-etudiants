<?php // Fichier : includes/header.php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des étudiants</title>
    <link rel="stylesheet" href="<?php echo $racine; ?>css/style.css">
</head>
<body>
    <nav>
        <a href="<?php echo $racine; ?>index.php">Accueil</a>
        <a href="<?php echo $racine; ?>etudiants/index.php">Étudiants</a>
        <a href="<?php echo $racine; ?>filieres/index.php">Filières</a>
        <a href="<?php echo $racine; ?>niveaux/index.php">Niveaux</a>
        <span style="float: right;">
            <a href="<?php echo $racine; ?>login.php">Connexion</a>
            <a href="<?php echo $racine; ?>logout.php">Déconnexion</a>
        </span>
    </nav>
    <main>
