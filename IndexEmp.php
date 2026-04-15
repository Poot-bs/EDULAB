<?php include("header.php"); ?>
<div class="page-header">
    <h2>Gestion des Emprunts</h2>
</div>
<div class="dashboard-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
    <a href="nouveauEmprunt.php" class="stat-card">
    <div class="icon-wrapper">
        <i class="fas fa-hand-holding-heart"></i>
    </div>
    <div class="info">
        <h3>Enregistrer un Prêt</h3>
        <p>Effectuer une action dans le système.</p>
    </div>
</a>

    <a href="supprimerEmprunt.php" class="stat-card">
    <div class="icon-wrapper">
        <i class="fas fa-undo-alt"></i>
    </div>
    <div class="info">
        <h3>Retour de Livre</h3>
        <p>Effectuer une action dans le système.</p>
    </div>
</a>

    <a href="listeEmprunts.php" class="stat-card">
    <div class="icon-wrapper">
        <i class="fas fa-clipboard-list"></i>
    </div>
    <div class="info">
        <h3>Historique des Emprunts</h3>
        <p>Effectuer une action dans le système.</p>
    </div>
</a>
</div>

<?php include("footer.php"); ?>