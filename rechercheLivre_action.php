<?php include ("connexion.php"); ?> 
<?php include("header.php"); ?>
<div class="page-header">
    <h2>Résultat de la recherche de livre</h2>
</div>
<div class="table-container" style="padding: 2rem;">
<?php 
$champ=$_POST['champ']; 
$valeur=$_POST['valeur']; 
$requet="select * from livre where $champ = '$valeur'"; 
$res= mysqli_query($idcon, $requet); 
$nbr=mysqli_num_rows($res); 

if($nbr==0) {
    echo "<h3 style='color:#dc2626; text-align:center;'><i class='fas fa-exclamation-triangle'></i> Aucun livre trouvé avec $champ = $valeur</h3>";
} else {
    ?>
    <table> 
    <tr> 
        <th><i class="fas fa-barcode"></i> Code Livre</th> 
        <th><i class="fas fa-heading"></i> Titre</th> 
        <th><i class="fas fa-pen-nib"></i> Auteur</th> 
        <th><i class="fas fa-calendar-alt"></i> Date d'Édition</th> 
        <th><i class="fas fa-layer-group"></i> Quantité</th> 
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
    <a href="indexlivres.php" class="btn btn-secondary" style="text-decoration:none; display:inline-block;"><i class="fas fa-arrow-left"></i> Retour au catalogue</a>
</div>
<?php include("footer.php"); ?>
<?php include ("deconnexion.php"); ?>