<?php
// Fichier : niveaux/index.php
$racine = "../";
include "../config/connexion.php";
include "../includes/header.php";
$resultat = mysqli_query($conn, "SELECT id_niveau, nom_niveau FROM niveaux ORDER BY nom_niveau");
?>
<h1>Liste des niveaux</h1>
<?php $msg = $_GET["msg"] ?? ""; ?>
<?php if ($msg == "ajout") { ?><p class="succes">Niveau ajouté.</p>
<?php } elseif ($msg == "modif") { ?><p class="succes">Niveau modifié.</p>
<?php } elseif ($msg == "suppr") { ?><p class="succes">Niveau supprimé.</p>
<?php } ?>
<p><a href="ajouter.php">Ajouter un niveau</a></p>
<?php if (!$resultat) { ?>
    <p class="erreur">Impossible de lire les niveaux.</p>
<?php } elseif (mysqli_num_rows($resultat) == 0) { ?>
    <p>Aucun niveau enregistré.</p>
<?php } else { ?>
    <table>
        <tr><th>Nom</th><th>Actions</th></tr>
        <?php while ($ligne = mysqli_fetch_assoc($resultat)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($ligne["nom_niveau"]); ?></td>
            <td>
                <a href="modifier.php?id=<?php echo $ligne["id_niveau"]; ?>">Modifier</a>
                <a href="supprimer.php?id=<?php echo $ligne["id_niveau"]; ?>">Supprimer</a>
            </td>
        </tr>
        <?php } ?>
    </table>
<?php } ?>
<?php
mysqli_close($conn);
include "../includes/footer.php";
?>
