<?php
// Fichier : filieres/index.php
$racine = "../";
include "../config/connexion.php";
include "../includes/header.php";
$resultat = mysqli_query($conn, "SELECT id_filiere, nom_filiere FROM filieres ORDER BY nom_filiere");
?>
<h1>Liste des filières</h1>
<?php $msg = $_GET["msg"] ?? ""; ?>
<?php if ($msg == "ajout") { ?><p class="succes">Filière ajoutée.</p>
<?php } elseif ($msg == "modif") { ?><p class="succes">Filière modifiée.</p>
<?php } elseif ($msg == "suppr") { ?><p class="succes">Filière supprimée.</p>
<?php } ?>
<p><a href="ajouter.php">Ajouter une filière</a></p>
<?php if (!$resultat) { ?>
    <p class="erreur">Impossible de lire les filières.</p>
<?php } elseif (mysqli_num_rows($resultat) == 0) { ?>
    <p>Aucune filière enregistrée.</p>
<?php } else { ?>
    <table>
        <tr><th>Nom</th><th>Actions</th></tr>
        <?php while ($ligne = mysqli_fetch_assoc($resultat)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($ligne["nom_filiere"]); ?></td>
            <td>
                <a href="modifier.php?id=<?php echo $ligne["id_filiere"]; ?>">Modifier</a>
                <a href="supprimer.php?id=<?php echo $ligne["id_filiere"]; ?>">Supprimer</a>
            </td>
        </tr>
        <?php } ?>
    </table>
<?php } ?>
<?php
mysqli_close($conn);
include "../includes/footer.php";
?>
