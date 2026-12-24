<?php
// Fichier : niveaux/ajouter.php
$racine = "../";
include "../config/connexion.php";
$erreur = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST["nom_niveau"] ?? "");
    if ($nom == "") {
        $erreur = "Le nom est obligatoire.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO niveaux (nom_niveau) VALUES (?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $nom);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: index.php?msg=ajout");
                exit;
            }
            $erreur = "Impossible d'ajouter le niveau.";
            mysqli_stmt_close($stmt);
        } else {
            $erreur = "Erreur SQL.";
        }
    }
}
include "../includes/header.php";
?>
<h1>Ajouter un niveau</h1>
<?php if ($erreur != "") { ?>
    <p class="erreur"><?php echo $erreur; ?></p>
<?php } ?>
<form method="post">
    <label for="nom_niveau">Nom du niveau</label>
    <input type="text" id="nom_niveau" name="nom_niveau" maxlength="20" required>
    <button type="submit">Enregistrer</button>
</form>
<p><a href="index.php">Retour à la liste</a></p>
<?php
mysqli_close($conn);
include "../includes/footer.php";
?>
