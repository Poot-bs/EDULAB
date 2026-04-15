<?php include("header.php"); ?>
<div class="page-header">
    <h2>Retour de Livre (Supprimer l'emprunt)</h2>
</div>
<div class="form-container">
    <form action="supprimerEmprunt_action.php" method="POST">
        <div class="form-group">
            <label><i class="fas fa-user-graduate"></i> Code de l'étudiant:</label>
            <input type="number" name="codeE" placeholder="N° de l'étudiant" required>
        </div>

        <div class="form-group">
            <label><i class="fas fa-book"></i> Code du livre rendu:</label>
            <input type="number" name="codeL" placeholder="N° du livre" required>
        </div>

        <button type="submit" class="btn" ><i class="fas fa-undo"></i> Confirmer le retour (Supprimer)</button>
        <a href="IndexEmp.php" class="btn btn-secondary" style="display: block; text-align: center; text-decoration: none;"><i class="fas fa-arrow-left"></i> Annuler</a>
    </form>
</div>
<?php include("footer.php"); ?>