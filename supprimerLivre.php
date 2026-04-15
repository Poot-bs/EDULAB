<?php include("header.php"); ?>
<div class="page-header">
    <h2>Retirer un Livre</h2>
</div>
<div class="form-container">
    <form action="supprimerLivre_action.php" method="POST">
        <div class="form-group">
            <label><i class="fas fa-trash-alt"></i> Code du livre à supprimer:</label>
            <input type="number" name="codeL" placeholder="Ex: 1001" required>
        </div>

        <button type="submit" class="btn" ><i class="fas fa-minus-circle"></i> Supprimer définitivement</button>
        <a href="indexlivres.php" class="btn btn-secondary" style="display: block; text-align: center; text-decoration: none;"><i class="fas fa-arrow-left"></i> Annuler</a>
    </form>
</div>
<?php include("footer.php"); ?>