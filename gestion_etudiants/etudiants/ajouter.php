<?php
// Fichier : etudiants/ajouter.php
$racine = "../";
include "../config/connexion.php";
$erreur = "";
$matricule = $nom = $prenom = $date_naissance = $email = "";
$id_filiere = $id_niveau = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matricule = trim($_POST["matricule"] ?? "");
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $date_naissance = $_POST["date_naissance"] ?? "";
    $email = trim($_POST["email"] ?? "");
    $id_filiere = (int) ($_POST["id_filiere"] ?? 0);
    $id_niveau = (int) ($_POST["id_niveau"] ?? 0);

    if ($matricule == "" || $nom == "" || $prenom == "" || $date_naissance == ""
        || $email == "" || $id_filiere <= 0 || $id_niveau <= 0) {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email n'est pas valide.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO etudiants (matricule, nom, prenom, date_naissance, email, id_filiere, id_niveau) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssssii", $matricule, $nom, $prenom, $date_naissance, $email, $id_filiere, $id_niveau);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: index.php?msg=ajout");
                exit;
            }
            if (mysqli_stmt_errno($stmt) == 1062) {
                $erreur = "Ce matricule existe déjà.";
            } else {
                $erreur = "Impossible d'ajouter l'étudiant.";
            }
            mysqli_stmt_close($stmt);
        } else {
            $erreur = "Erreur SQL.";
        }
    }
}
$filieres = mysqli_query($conn, "SELECT id_filiere, nom_filiere FROM filieres ORDER BY nom_filiere");
$niveaux = mysqli_query($conn, "SELECT id_niveau, nom_niveau FROM niveaux ORDER BY nom_niveau");
if (!$filieres || !$niveaux) {
    die("Erreur SQL.");
}
include "../includes/header.php";
?>
<h1>Ajouter un étudiant</h1>
<?php if ($erreur != "") { ?>
    <p class="erreur"><?php echo $erreur; ?></p>
<?php } ?>
<form method="post">
    <p><label>Matricule
        <input type="text" name="matricule" maxlength="20" value="<?php echo htmlspecialchars($matricule); ?>" required>
    </label></p>
    <p><label>Nom
        <input type="text" name="nom" maxlength="50" value="<?php echo htmlspecialchars($nom); ?>" required>
    </label></p>
    <p><label>Prénom
        <input type="text" name="prenom" maxlength="80" value="<?php echo htmlspecialchars($prenom); ?>" required>
    </label></p>
    <p><label>Date de naissance
        <input type="date" name="date_naissance" maxlength="10" value="<?php echo htmlspecialchars($date_naissance); ?>" required>
    </label></p>
    <p><label>Email
        <input type="email" name="email" maxlength="100" value="<?php echo htmlspecialchars($email); ?>" required>
    </label></p>
    <p><label>Filière
        <select name="id_filiere" required>
            <option value="">-- Choisir --</option>
            <?php while ($l = mysqli_fetch_assoc($filieres)) { ?>
                <option value="<?php echo $l["id_filiere"]; ?>" <?php if ($l["id_filiere"] == $id_filiere) echo "selected"; ?>>
                    <?php echo htmlspecialchars($l["nom_filiere"]); ?>
                </option>
            <?php } ?>
        </select>
    </label></p>
    <p><label>Niveau
        <select name="id_niveau" required>
            <option value="">-- Choisir --</option>
            <?php while ($l = mysqli_fetch_assoc($niveaux)) { ?>
                <option value="<?php echo $l["id_niveau"]; ?>" <?php if ($l["id_niveau"] == $id_niveau) echo "selected"; ?>>
                    <?php echo htmlspecialchars($l["nom_niveau"]); ?>
                </option>
            <?php } ?>
        </select>
    </label></p>
    <button type="submit">Enregistrer</button>
</form>
<p><a href="index.php">Retour à la liste</a></p>
<?php
mysqli_close($conn);
include "../includes/footer.php";
?>
