<?php include("header.php"); ?>
<div class="page-header">
    <h2>Ajouter un Nouveau Livre</h2>
</div>
<div class="form-container">
    <form action="nouveauLivre_action.php" method="POST">
        <div class="form-group">
            <label><i class="fas fa-barcode"></i> Code Livre:</label>
            <input type="number" name="code" placeholder="Ex: 1001" required>
        </div>

        <div class="form-group">
            <label><i class="fas fa-heading"></i> Titre:</label>
            <input type="text" name="titre" placeholder="Titre de l'ouvrage" required>
        </div>

        <div class="form-group">
            <label><i class="fas fa-pen-nib"></i> Auteur:</label>
            <input type="text" name="auteur" required>
        </div>

        <div class="form-group">
            <label><i class="fas fa-calendar-alt"></i> Date d'Édition:</label>
            <input type="date" name="dateEdition" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-layer-group"></i> Quantité:</label>
            <input type="number" name="quantite" min="1" value="1" required>
        </div>
        <button type="submit" class="btn"><i class="fas fa-plus-circle"></i> Ajouter au catalogue</button>
        <a href="indexlivres.php" class="btn btn-secondary" style="display: block; text-align: center; text-decoration: none;"><i class="fas fa-arrow-left"></i> Annuler</a>
    </form>
</div>
<?php include("footer.php"); ?>