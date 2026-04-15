<?php include("header.php"); ?>
<div class="page-header">
    <h2>Administration des Étudiants</h2>
</div>
<div class="dashboard-grid">
    <a href="nouveauEtudiant.php" class="stat-card">
    <div class="icon-wrapper">
        <i class="fas fa-plus-circle"></i>
    </div>
    <div class="info">
        <h3>Nouveau Profil</h3>
        <p>Ajouter une nouvelle entrée au système.</p>
    </div>
</a>

    <a href="supprimerEtudiant.php" class="stat-card">
    <div class="icon-wrapper">
        <i class="fas fa-trash-alt"></i>
    </div>
    <div class="info">
        <h3>Supprimer</h3>
        <p>Retirer une information existante de la base.</p>
    </div>
</a>

    <a href="modifierEtudiant.php" class="stat-card">
    <div class="icon-wrapper">
        <i class="fas fa-edit"></i>
    </div>
    <div class="info">
        <h3>Mettre à jour</h3>
        <p>Modifier les détails et informations.</p>
    </div>
</a>

    <a href="rechercheEtud.php" class="stat-card">
    <div class="icon-wrapper">
        <i class="fas fa-search"></i>
    </div>
    <div class="info">
        <h3>Rechercher</h3>
        <p>Trouver et consulter une fiche précise.</p>
    </div>
</a>

    <a href="listeEtudiants.php" class="stat-card">
    <div class="icon-wrapper">
        <i class="fas fa-list"></i>
    </div>
    <div class="info">
        <h3>Gérer la liste globale</h3>
        <p>Visualiser et administrer l'ensemble des données.</p>
    </div>
</a>
</div>

<?php include("footer.php"); ?>