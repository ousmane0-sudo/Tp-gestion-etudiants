<?php
// Fichier : etudiants/supprimer.php
$racine = "../";
include "../config/connexion.php";
$erreur = "";
$matricule = trim($_GET["matricule"] ?? "");
if ($matricule == "") {
    header("Location: index.php");
    exit;
}
$stmt = mysqli_prepare($conn, "SELECT * FROM etudiants WHERE matricule = ?");
if (!$stmt) {
    die("Erreur SQL.");
}
mysqli_stmt_bind_param($stmt, "s", $matricule);
if (!mysqli_stmt_execute($stmt)) {
    die("Erreur SQL.");
}
$etudiant = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
if (!$etudiant) {
    header("Location: index.php");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = mysqli_prepare($conn, "DELETE FROM etudiants WHERE matricule = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $matricule);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php?msg=suppr");
            exit;
        }
        mysqli_stmt_close($stmt);
    }
    $erreur = "Impossible de supprimer l'étudiant.";
}
include "../includes/header.php";
?>
<h1>Supprimer un étudiant</h1>
<?php if ($erreur != "") { ?>
    <p class="erreur"><?php echo $erreur; ?></p>
<?php } ?>
<p>Voulez-vous vraiment supprimer <strong><?php echo htmlspecialchars($etudiant["prenom"] . " " . $etudiant["nom"]); ?></strong> ?</p>
<form method="post">
    <button type="submit">Oui, supprimer</button>
</form>
<p><a href="index.php">Annuler</a></p>
<?php
mysqli_close($conn);
include "../includes/footer.php";
?>
