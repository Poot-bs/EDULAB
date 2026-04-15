<?php 
mysqli_report(MYSQLI_REPORT_OFF);
$idcon=mysqli_connect("localhost" ,"root", "");
if($idcon) 
{ 
    $okbd=mysqli_select_db($idcon ,"biblio");
    if($okbd==FALSE) 
        echo "<br/>Base incorrect <br/>"; 
} 
else 
{
    echo "Erreur de connexion avec le serveur:<br/>"; 
}
?>