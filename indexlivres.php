<?php include("header.php"); ?>
<div class="page-header">
    <h2>Administration des Livres</h2>
</div>
<div class="dashboard-grid">
    <a href="nouveauLivre.php" class="stat-card">
    <div class="icon-wrapper">
        <i class="fas fa-book-medical"></i>
    </div>
    <div class="info">
        <h3>Nouveau Livre</h3>
        <p>Ajouter une nouvelle entrée au système.</p>
    </div>
</a>

    <a href="supprimerLivre.php" class="stat-card">
    <div class="icon-wrapper">
        <i class="fas fa-trash-alt"></i>
    </div>
    <div class="info">
        <h3>Retirer du catalogue</h3>
        <p>Effectuer une action dans le système.</p>
    </div>
</a>

    <a href="modifierLivre.php" class="stat-card">
    <div class="icon-wrapper">
        <i class="fas fa-edit"></i>
    </div>
    <div class="info">
        <h3>Mettre à jour</h3>
        <p>Modifier les détails et informations.</p>
    </div>
</a>

    <a href="rechercheLivre.php" class="stat-card">
    <div class="icon-wrapper">
        <i class="fas fa-search"></i>
    </div>
    <div class="info">
        <h3>Rechercher</h3>
        <p>Trouver et consulter une fiche précise.</p>
    </div>
</a>

    <a href="listeLivres.php" class="stat-card">
    <div class="icon-wrapper">
        <i class="fas fa-list"></i>
    </div>
    <div class="info">
        <h3>Inventaire global</h3>
        <p>Effectuer une action dans le système.</p>
    </div>
</a>
</div>

<?php include("footer.php"); ?>