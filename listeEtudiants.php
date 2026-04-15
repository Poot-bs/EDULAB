<?php include("header.php"); ?>
<div class="page-header">
    <h2>Registre des Étudiants</h2>
</div>
<?php 
$idcon=mysqli_connect("localhost" ,"root", ""); 
$okbd=mysqli_select_db($idcon ,"biblio"); 
$requet="select * from etudiant"; 
$res= mysqli_query($idcon, $requet); 
?> 
<div class="table-container">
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
    mysqli_close($idcon); 
    ?> 
    </table>
</div>
<br/>
<div style="text-align: center;">
    <a href="IndexEtud.php" class="btn btn-secondary" style="text-decoration:none; display:inline-block;"><i class="fas fa-arrow-left"></i> Retour</a>
</div>
<?php include("footer.php"); ?>