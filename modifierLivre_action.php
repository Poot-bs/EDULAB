<?php include ("connexion.php"); ?>
<?php include("header.php"); ?>
<div class="form-container" style="text-align: center; margin-top: 2rem;">
	<div class="page-header">
    <h2><i class="fas fa-info-circle"></i> Résultat de l'opération</h2>
</div>
<?php 
$code=$_POST['code']; 
$titre=$_POST['titre']; 
$auteur=$_POST['auteur']; 
$dateEdition=$_POST['dateEdition']; 
$quantite=$_POST['quantite'];

$requet="update livre set Titre='$titre', Auteur='$auteur', DateEdition='$dateEdition', Quantite='$quantite' where CodeLivre='$code'"; 

// 1. Validation des champs vides (Server Side)
$has_empty = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $val) {
        if (trim($val) === '') {
            $has_empty = true;
            break;
        }
    }
}

if ($has_empty) {
    echo "<div class='alert alert-warning'><i class='fas fa-exclamation-triangle'></i><div><h4>Informations Manquantes</h4><p>Le système a détecté que certaines informations n'ont pas été remplies. Veuillez vérifier tous les champs du formulaire !</p></div></div>";
} else {
    // 2. Exécution de la requête
    $ok = @mysqli_query($idcon, $requet);
    
    if ($ok === false) {
        $err = mysqli_errno($idcon);
        if ($err == 1062) {
            $msg = "Erreur de duplication : le code spécifié existe déjà dans le système.";
        } elseif ($err == 1452) {
            $msg = "Action impossible : l'information référencée (Code Étudiant ou Code Livre) est introuvable dans la base de données !";
        } else {
            $msg = "Erreur serveur ($err). Veuillez vérifier vos données d'entrée.";
        }
        
        echo "<div class='alert alert-danger'><i class='fas fa-times-circle'></i><div><h4>Action Impossible</h4><p>$msg</p></div></div>";
    } else {
        echo "<div class='alert alert-success'><i class='fas fa-check-circle'></i><div><h4>Opération Réussie</h4><p>L'enregistrement a été traité et mis à jour avec le statut validé dans la plateforme !</p></div></div>";
    }
} 
?> 
<br/><br/><a href="indexlivres.php" class="btn"><i class="fas fa-arrow-left"></i> Retour au menu</a>

</div>
<?php include("footer.php"); ?>
<?php include ("deconnexion.php"); ?>