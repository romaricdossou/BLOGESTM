<?php
// blog/inscription.php
session_start();

// Si déjà connecté, rediriger vers l'accueil
if (isset($_SESSION['utilisateur_id'])) {
    header('Location: accueil.php');
    exit();
}

require_once 'config/connexion.php';
require_once 'fonctions.php';

$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = trim($_POST['prenom'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    // Validation
    if (empty($prenom) || empty($nom) || empty($email) || empty($mot_de_passe)) {
        $erreur = 'Tous les champs sont obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'L\'adresse email n\'est pas valide.';
    } elseif ($mot_de_passe !== $confirmation) {
        $erreur = 'Les mots de passe ne correspondent pas.';
    } else {
        // Vérifier si l'email existe déjà
        $sql = "SELECT id FROM blog_utilisateurs WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email]);

        if ($stmt->fetch()) {
            $erreur = 'Cette adresse email est déjà utilisée.';
        } else {
            // Hacher le mot de passe
            $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

            // Insérer l'utilisateur
            $sql = "INSERT INTO blog_utilisateurs (prenom, nom, email, mot_de_passe) 
                    VALUES (:prenom, :nom, :email, :mot_de_passe)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':prenom' => $prenom,
                ':nom' => $nom,
                ':email' => $email,
                ':mot_de_passe' => $mot_de_passe_hash
            ]);

            // Récupérer l'ID du nouvel utilisateur
            $utilisateur_id = $pdo->lastInsertId();

            // Connecter automatiquement
            $_SESSION['utilisateur_id'] = $utilisateur_id;
            $_SESSION['utilisateur_prenom'] = $prenom;
            $_SESSION['utilisateur_nom'] = $nom;

            session_regenerate_id(true);

            // Rediriger vers l'accueil
            header('Location: accueil.php');
            exit();
        }
    }
}
?>

<?php
$page_title = 'Inscription - Blog ESTM';
include 'composants/head.php';
?>

        <h1>Inscription</h1>

        <?php if ($erreur): ?>
            <div class="erreur"><?= e($erreur) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Prénom *</label>
            <input type="text" name="prenom" value="<?= e($_POST['prenom'] ?? '') ?>" required>

            <label>Nom *</label>
            <input type="text" name="nom" value="<?= e($_POST['nom'] ?? '') ?>" required>

            <label>Email *</label>
            <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>

            <label>Mot de passe *</label>
            <input type="password" name="mot_de_passe" required>

            <label>Confirmer le mot de passe *</label>
            <input type="password" name="confirmation" required>

            <button type="submit">S'inscrire</button>
        </form>

        <div class="lien">
            Déjà un compte ? <a href="connexion.php">Connectez-vous</a>
        </div>
    </div>
</body>

</html>