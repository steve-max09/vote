<?php
$pdo = new PDO(
    'mysql:host=db;dbname=' . getenv('APP_DATABASE_NAME') . ';charset=utf8mb4',
    getenv('APP_DATABASE_USER'),
    getenv('APP_DATABASE_PASSWORD')
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$oui = $pdo->query("SELECT COUNT(*) FROM votes WHERE choix = 'oui'")->fetchColumn();
$non = $pdo->query("SELECT COUNT(*) FROM votes WHERE choix = 'non'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultats</title>
</head>
<body>
<h1>Résultats du vote</h1>

<ul>
    <li>Oui : <?= $oui ?> vote(s)</li>
    <li>Non : <?= $non ?> vote(s)</li>
</ul>

<p><a href="votes.php">Retour au vote</a></p>
</body>
</html>