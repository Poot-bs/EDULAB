<?php include("header.php"); ?>
<div class="page-header">
    <h2>Rechercher un Livre</h2>
</div>
<div class="form-container">
    <form action="rechercheLivre_action.php" method="POST">
        <div class="form-group">
            <label><i class="fas fa-filter"></i> Chercher par:</label>
            <select name="champ" required>
                <option value="CodeLivre">Code Livre</option>
                <option value="Titre">Titre</option>
                <option value="Auteur">Auteur</option>
                <option value="DateEdition">Date Édition</option>
            </select>
        </div>

        <div class="form-group">
            <label><i class="fas fa-keyboard"></i> Valeur:</label>
            <input type="text" name="valeur" placeholder="Mot-clé..." required>
        </div>

        <button type="submit" class="btn"><i class="fas fa-search"></i> Lancer la recherche</button>
        <a href="indexlivres.php" class="btn btn-secondary" style="display: block; text-align: center; text-decoration: none;"><i class="fas fa-arrow-left"></i> Annuler</a>
    </form>
</div>
<?php include("footer.php"); ?>