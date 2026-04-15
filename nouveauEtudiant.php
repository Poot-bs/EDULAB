<?php include("header.php"); ?>
<div class="page-header">
    <h2>Inscription d'un Nouveau Étudiant</h2>
</div>
<div class="form-container">
    <form action="nouveauEtud_action.php" method="POST">
        <div class="form-group">
            <label><i class="fas fa-id-card"></i> Code Étudiant:</label>
            <input type="number" name="code" placeholder="Ex: 001" required>
        </div>

        <div class="form-group">
            <label><i class="fas fa-user"></i> Nom:</label>
            <input type="text" name="nom" required>
        </div>

        <div class="form-group">
            <label><i class="fas fa-user-circle"></i> Prénom:</label>
            <input type="text" name="prenom" required>
        </div>

        <div class="form-group">
            <label><i class="fas fa-map-marker-alt"></i> Adresse:</label>
            <input type="text" name="adresse" required>
        </div>

        <div class="form-group">
            <label><i class="fas fa-chalkboard"></i> Classe:</label>
            <input type="text" name="classe" required>
        </div>

        <button type="submit" class="btn"><i class="fas fa-save"></i> Enregistrer</button>
        <a href="IndexEtud.php" class="btn btn-secondary" style="display: block; text-align: center; text-decoration: none;"><i class="fas fa-arrow-left"></i> Annuler</a>
    </form>
</div>
<?php include("footer.php"); ?>