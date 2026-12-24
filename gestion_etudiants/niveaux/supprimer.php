<?php
// Fichier : niveaux/supprimer.php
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
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = mysqli_prepare($conn, "DELETE FROM niveaux WHERE id_niveau = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php?msg=suppr");
            exit;
        }
        if (mysqli_stmt_errno($stmt) == 1451) {
            $erreur = "Suppression impossible : des étudiants utilisent ce niveau.";
        } else {
            $erreur = "Impossible de supprimer le niveau.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $erreur = "Erreur SQL.";
    }
}
include "../includes/header.php";
?>
<h1>Supprimer un niveau</h1>
<?php if ($erreur != "") { ?>
    <p class="erreur"><?php echo $erreur; ?></p>
<?php } ?>
<p>Voulez-vous vraiment supprimer le niveau <strong><?php echo htmlspecialchars($niveau["nom_niveau"]); ?></strong> ?</p>
<form method="post">
    <button type="submit">Oui, supprimer</button>
</form>
<p><a href="index.php">Annuler</a></p>
<?php
mysqli_close($conn);
include "../includes/footer.php";
?>
