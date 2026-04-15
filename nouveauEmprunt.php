<?php include("header.php"); ?>
<div class="page-header">
    <h2>Enregistrer un Nouvel Emprunt</h2>
</div>
<div class="form-container">
    <form action="nouveauEmprunt_action.php" method="POST">
        <div class="form-group">
            <label><i class="fas fa-user-graduate"></i> Code Étudiant:</label>
            <input type="number" name="codeE" placeholder="N° de l'étudiant" required>
        </div>

        <div class="form-group">
            <label><i class="fas fa-book"></i> Code Livre:</label>
            <input type="number" name="codeL" placeholder="N° du livre prêté" required>
        </div>

        <div class="form-group">
            <label><i class="fas fa-calendar-day"></i> Date d'emprunt:</label>
            <input type="date" name="dateEmprunt" required>
        </div>

        <button type="submit" class="btn"><i class="fas fa-check-circle"></i> Valider l'emprunt</button>
        <a href="IndexEmp.php" class="btn btn-secondary" style="display: block; text-align: center; text-decoration: none;"><i class="fas fa-arrow-left"></i> Annuler</a>
    </form>
</div>
<?php include("footer.php"); ?>