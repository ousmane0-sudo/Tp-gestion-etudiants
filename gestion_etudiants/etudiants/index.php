<?php
// Fichier : etudiants/index.php
$racine = "../";
include "../config/connexion.php";
include "../includes/header.php";
$sql = "SELECT e.matricule, e.nom, e.prenom, e.date_naissance, e.email, f.nom_filiere, n.nom_niveau
        FROM etudiants e
        JOIN filieres f ON e.id_filiere = f.id_filiere
        JOIN niveaux n ON e.id_niveau = n.id_niveau
        ORDER BY e.nom, e.prenom";
$resultat = mysqli_query($conn, $sql);
?>
<h1>Liste des étudiants</h1>
<?php $msg = $_GET["msg"] ?? ""; ?>
<?php if ($msg == "ajout") { ?><p class="succes">Étudiant ajouté.</p>
<?php } elseif ($msg == "modif") { ?><p class="succes">Étudiant modifié.</p>
<?php } elseif ($msg == "suppr") { ?><p class="succes">Étudiant supprimé.</p>
<?php } ?>
<p><a href="ajouter.php">Ajouter un étudiant</a></p>
<?php if (!$resultat) { ?>
    <p class="erreur">Impossible de lire les étudiants.</p>
<?php } elseif (mysqli_num_rows($resultat) == 0) { ?>
    <p>Aucun étudiant enregistré.</p>
<?php } else { ?>
    <table>
        <tr><th>Matricule</th><th>Nom</th><th>Prénom</th><th>Date de naissance</th><th>Email</th><th>Filière</th><th>Niveau</th><th>Actions</th></tr>
        <?php while ($ligne = mysqli_fetch_assoc($resultat)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($ligne["matricule"]); ?></td>
            <td><?php echo htmlspecialchars($ligne["nom"]); ?></td>
            <td><?php echo htmlspecialchars($ligne["prenom"]); ?></td>
            <td><?php echo htmlspecialchars($ligne["date_naissance"]); ?></td>
            <td><?php echo htmlspecialchars($ligne["email"]); ?></td>
            <td><?php echo htmlspecialchars($ligne["nom_filiere"]); ?></td>
            <td><?php echo htmlspecialchars($ligne["nom_niveau"]); ?></td>
            <td>
                <a href="modifier.php?matricule=<?php echo urlencode($ligne["matricule"]); ?>">Modifier</a>
                <a href="supprimer.php?matricule=<?php echo urlencode($ligne["matricule"]); ?>">Supprimer</a>
            </td>
        </tr>
        <?php } ?>
    </table>
<?php } ?>
<?php
mysqli_close($conn);
include "../includes/footer.php";
?>
