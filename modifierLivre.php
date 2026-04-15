<?php include("header.php"); ?>
<div class="page-header">
    <h2>Modifier les Informations d'un Livre</h2>
</div>
<div class="form-container">
    <form action="modifierLivre_action.php" method="POST">
        <div class="form-group">
            <label><i class="fas fa-barcode"></i> Code Livre Existant:</label>
            <input type="number" name="code" placeholder="Obligatoire" required>
        </div>
        <hr style="margin: 1rem 0; border: 0; border-top: 1px solid #e5e7eb;">
        <div class="form-group">
            <label><i class="fas fa-heading"></i> Nouveau Titre:</label>
            <input type="text" name="titre" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-pen-nib"></i> Nouvel Auteur:</label>
            <input type="text" name="auteur" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-calendar-alt"></i> Nouvelle Date d'Édition:</label>
            <input type="date" name="dateEdition" required>
        </div>        <div class="form-group">
            <label><i class="fas fa-layer-group"></i> Nouvelle Quantité:</label>
            <input type="number" name="quantite" min="0" required>
        </div>
        <button type="submit" class="btn"><i class="fas fa-sync"></i> Mettre à jour</button>
        <a href="indexlivres.php" class="btn btn-secondary" style="display: block; text-align: center; text-decoration: none;"><i class="fas fa-arrow-left"></i> Annuler</a>
    </form>
</div>
<?php include("footer.php"); ?>