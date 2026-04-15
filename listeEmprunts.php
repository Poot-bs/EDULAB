<?php include("header.php"); ?>
<div class="page-header">
    <h2>Historique des Emprunts Actifs</h2>
</div>
<?php 
$idcon=mysqli_connect("localhost" ,"root", ""); 
$okbd=mysqli_select_db($idcon ,"biblio"); 
$requet="select * from emprunter"; 
$res= mysqli_query($idcon, $requet); 
?> 
<div class="table-container">
    <table> 
    <tr> 
        <th><i class="fas fa-user-graduate"></i> Code Étudiant</th> 
        <th><i class="fas fa-book"></i> Code Livre</th> 
        <th><i class="fas fa-calendar-day"></i> Date d'emprunt</th> 
    </tr> 
    <?php while($ligne=mysqli_fetch_array($res)) 
    { 
    ?> 
    <tr> 
        <td><span style="font-weight: 600; color: var(--primary);"><?php echo $ligne[0]; ?></span></td> 
        <td><?php echo $ligne[1]; ?></td> 
        <td><?php echo $ligne[2]; ?></td> 
    </tr> 
    <?php 
    } 
    mysqli_close($idcon); 
    ?> 
    </table>
</div>
<br/>
<div style="text-align: center;">
    <a href="IndexEmp.php" class="btn btn-secondary" style="text-decoration:none; display:inline-block;"><i class="fas fa-arrow-left"></i> Retour</a>
</div>
<?php include("footer.php"); ?>