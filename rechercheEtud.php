<?php include("header.php"); ?>
<div class="page-header">
    <h2>Rechercher un Étudiant</h2>
</div>
<div class="form-container">
    <form action="rechercheEtud_action.php" method="POST">
        <div class="form-group">
            <label><i class="fas fa-filter"></i> Critère de recherche:</label>
            <select name="champ" required>
                <option value="CodeEtudiant">Code Étudiant</option>
                <option value="Nom">Nom</option>
                <option value="Prenom">Prénom</option>
                <option value="Adresse">Adresse</option>
                <option value="Classe">Classe</option>
            </select>
        </div>

        <div class="form-group">
            <label><i class="fas fa-keyboard"></i> Valeur:</label>
            <input type="text" name="valeur" placeholder="Entrez votre recherche..." required>
        </div>

        <button type="submit" class="btn"><i class="fas fa-search"></i> Lancer la recherche</button>
        <a href="IndexEtud.php" class="btn btn-secondary" style="display: block; text-align: center; text-decoration: none;"><i class="fas fa-arrow-left"></i> Annuler</a>
    </form>
</div>
<?php include("footer.php"); ?>