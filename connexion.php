<?php
// blog/connexion.php
session_start();

// Si déjà connecté, rediriger vers l'accueil
if (isset($_SESSION['utilisateur_id'])) {
    header('Location: accueil.php');
    exit();
}

require_once 'config/connexion.php';
require_once 'fonctions.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if (!empty($email) && !empty($mot_de_passe)) {
        // Rechercher l'utilisateur par email
        $sql = "SELECT id, prenom, nom, mot_de_passe FROM blog_utilisateurs WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        $utilisateur = $stmt->fetch();

        // Vérifier le mot de passe
        if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
            // Connexion réussie
            $_SESSION['utilisateur_id'] = $utilisateur['id'];
            $_SESSION['utilisateur_prenom'] = $utilisateur['prenom'];
            $_SESSION['utilisateur_nom'] = $utilisateur['nom'];

            session_regenerate_id(true);

            header('Location: accueil.php');
            exit();
        } else {
            // Message générique (ne précise pas si c'est l'email ou le mot de passe)
            $erreur = 'Email ou mot de passe incorrect.';
        }
    } else {
        $erreur = 'Veuillez remplir tous les champs.';
    }
}
?>

<?php
$page_title = 'Connexion - Blog ESTM';
include 'composants/head.php';
?>

        <h1>Connexion</h1>

        <?php if ($erreur): ?>
            <div class="erreur"><?= e($erreur) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Email *</label>
            <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>

            <label>Mot de passe *</label>
            <input type="password" name="mot_de_passe" required>

            <button type="submit">Se connecter</button>
        </form>

        <div class="lien">
            Pas encore de compte ? <a href="inscription.php">Inscrivez-vous</a>
        </div>
    </div>
</body>

</html>