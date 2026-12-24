<?php
// Fichier : filieres/ajouter.php
$racine = "../";
include "../config/connexion.php";
$erreur = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST["nom_filiere"] ?? "");
    if ($nom == "") {
        $erreur = "Le nom est obligatoire.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO filieres (nom_filiere) VALUES (?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $nom);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: index.php?msg=ajout");
                exit;
            }
            $erreur = "Impossible d'ajouter la filière.";
            mysqli_stmt_close($stmt);
        } else {
            $erreur = "Erreur SQL.";
        }
    }
}
include "../includes/header.php";
?>
<h1>Ajouter une filière</h1>
<?php if ($erreur != "") { ?>
    <p class="erreur"><?php echo $erreur; ?></p>
<?php } ?>
<form method="post">
    <label for="nom_filiere">Nom de la filière</label>
    <input type="text" id="nom_filiere" name="nom_filiere" maxlength="100" required>
    <button type="submit">Enregistrer</button>
</form>
<p><a href="index.php">Retour à la liste</a></p>
<?php
mysqli_close($conn);
include "../includes/footer.php";
?>
