<?php include("header.php"); ?>
<div class="page-header">
    <h2>Catalogue des Livres</h2>
</div>
<?php 
$idcon=mysqli_connect("localhost" ,"root", ""); 
$okbd=mysqli_select_db($idcon ,"biblio"); 
$requet="select * from livre"; 
$res= mysqli_query($idcon, $requet); 
?> 
<div class="table-container">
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
    mysqli_close($idcon); 
    ?> 
    </table>
</div>
<br/>
<div style="text-align: center;">
    <a href="indexlivres.php" class="btn btn-secondary" style="text-decoration:none; display:inline-block;"><i class="fas fa-arrow-left"></i> Retour</a>
</div>
<?php include("footer.php"); ?>