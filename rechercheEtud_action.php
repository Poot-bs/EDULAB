<?php include ("connexion.php"); ?> 
<?php include("header.php"); ?>
<div class="page-header">
    <h2>Résultat de la recherche</h2>
</div>
<div class="table-container" style="padding: 2rem;">
<?php 
$champ=$_POST['champ']; 
$valeur=$_POST['valeur']; 
$requet="select * from etudiant where $champ = '$valeur'"; 
$res= mysqli_query($idcon, $requet); 
$nbr=mysqli_num_rows($res); 

if($nbr==0) {
    echo "<h3 style='color:#dc2626; text-align:center;'><i class='fas fa-exclamation-triangle'></i> Aucun étudiant trouvé avec $champ = $valeur</h3>";
} else {
    ?>
    <table> 
    <tr> 
        <th><i class="fas fa-barcode"></i> Code</th> 
        <th><i class="fas fa-user"></i> Nom</th> 
        <th><i class="fas fa-user"></i> Prénom</th> 
        <th><i class="fas fa-map-marker-alt"></i> Adresse</th> 
        <th><i class="fas fa-chalkboard"></i> Classe</th> 
    </tr> 
    <?php while($ligne=mysqli_fetch_array($res)) 
    { 
    ?> 
    <tr> 
        <td><?php echo $ligne[0]; ?></td> 
        <td><?php echo $ligne[1]; ?></td> 
        <td><?php echo $ligne[2]; ?></td> 
        <td><?php echo $ligne[3]; ?></td> 
        <td><?php echo $ligne[4]; ?></td> 
    </tr> 
    <?php 
    }
    echo "</table>";
}
?> 
</div>
<br/>
<div style="text-align: center;">
    <a href="IndexEtud.php" class="btn btn-secondary" style="text-decoration:none; display:inline-block;"><i class="fas fa-arrow-left"></i> Retour au menu</a>
</div>
<?php include("footer.php"); ?>
<?php include ("deconnexion.php"); ?>