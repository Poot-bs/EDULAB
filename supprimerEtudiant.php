<?php include("header.php"); ?>
<div class="page-header">
    <h2>Supprimer un Étudiant</h2>
</div>
<div class="form-container">
    <form action="supprimerEtud_action.php" method="POST">
        <div class="form-group">
            <label><i class="fas fa-trash"></i> Code de l'étudiant à supprimer:</label>
            <input type="number" name="codeE" placeholder="Ex: 001" required>
        </div>

        <button type="submit" class="btn" ><i class="fas fa-user-minus"></i> Supprimer définitivement</button>
        <a href="IndexEtud.php" class="btn btn-secondary" style="display: block; text-align: center; text-decoration: none;"><i class="fas fa-arrow-left"></i> Annuler</a>
    </form>
</div>
<?php include("footer.php"); ?>