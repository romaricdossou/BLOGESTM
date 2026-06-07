<nav>
    <a href="accueil.php">Accueil</a>
    <?php if (estConnecte()): ?>
        <a href="publier.php">Publier</a>
        <a href="mes-articles.php">Mes articles</a>
        <a href="profil.php">Profil</a>
        <a href="deconnexion.php">Déconnexion</a>
        <span class="user-info">Bonjour <?= e($_SESSION['utilisateur_prenom']) ?> !</span>
    <?php else: ?>
        <a href="inscription.php">Inscription</a>
        <a href="connexion.php">Connexion</a>
    <?php endif; ?>
</nav>
