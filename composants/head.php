<?php
if (!function_exists('e')) {
    function e($texte)
    {
        return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title ?? 'Blog ESTM') ?></title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <?php include __DIR__ . '/navigation.php'; ?>
