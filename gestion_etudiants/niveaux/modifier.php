<?php
// Fichier : niveaux/modifier.php
$racine = "../";
include "../config/connexion.php";
$erreur = "";
$id = (int) ($_GET["id"] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}
$stmt = mysqli_prepare($conn, "SELECT nom_niveau FROM niveaux WHERE id_niveau = ?");
if (!$stmt) {
    die("Erreur SQL.");
}
mysqli_stmt_bind_param($stmt, "i", $id);
if (!mysqli_stmt_execute($stmt)) {
    die("Erreur SQL.");
}
$niveau = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
if (!$niveau) {
    header("Location: index.php");
    exit;
}
$nom = $niveau["nom_niveau"];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST["nom_niveau"] ?? "");
    if ($nom == "") {
        $erreur = "Le nom est obligatoire.";
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE niveaux SET nom_niveau = ? WHERE id_niveau = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "si", $nom, $id);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: index.php?msg=modif");
                exit;
            }
            $erreur = "Impossible de modifier le niveau.";
            mysqli_stmt_close($stmt);
        } else {
            $erreur = "Erreur SQL.";
        }
    }
}
include "../includes/header.php";
?>
<h1>Modifier un niveau</h1>
<?php if ($erreur != "") { ?>
    <p class="erreur"><?php echo $erreur; ?></p>
<?php } ?>
<form method="post">
    <label for="nom_niveau">Nom du niveau</label>
    <input type="text" id="nom_niveau" name="nom_niveau" maxlength="20" value="<?php echo htmlspecialchars($nom); ?>" required>
    <button type="submit">Enregistrer</button>
</form>
<p><a href="index.php">Retour à la liste</a></p>
<?php
mysqli_close($conn);
include "../includes/footer.php";
?>
