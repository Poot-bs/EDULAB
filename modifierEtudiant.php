<?php include("header.php"); ?>
<div class="page-header">
    <h2>Modification du Profil Étudiant</h2>
</div>
<div class="form-container">
    <form action="modifierEtud_action.php" method="POST">
        <div class="form-group">
            <label><i class="fas fa-id-card"></i> Code Étudiant Existant:</label>
            <input type="number" name="code" placeholder="Obligatoire" required>
        </div>
        <hr style="margin: 1rem 0; border: 0; border-top: 1px solid #e5e7eb;">
        <div class="form-group">
            <label><i class="fas fa-user"></i> Nouveau Nom:</label>
            <input type="text" name="nom" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-user-circle"></i> Nouveau Prénom:</label>
            <input type="text" name="prenom" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-map-marker-alt"></i> Nouvelle Adresse:</label>
            <input type="text" name="adresse" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-chalkboard"></i> Nouvelle Classe:</label>
            <input type="text" name="classe" required>
        </div>

        <button type="submit" class="btn"><i class="fas fa-sync-alt"></i> Mettre à jour</button>
        <a href="IndexEtud.php" class="btn btn-secondary" style="display: block; text-align: center; text-decoration: none;"><i class="fas fa-arrow-left"></i> Annuler</a>
    </form>
</div>
<?php include("footer.php"); ?>