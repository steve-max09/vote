<?php
session_start();

$userId = $_SERVER['REMOTE_ADDR'];

$pdo = new PDO(
    'mysql:host=db;dbname=' . getenv('APP_DATABASE_NAME') . ';charset=utf8mb4',
    getenv('APP_DATABASE_USER'),
    getenv('APP_DATABASE_PASSWORD')
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $choix = $_POST['choix'] ?? null;

    if ($choix === 'oui' || $choix === 'non') {
        // Vérifier s'il a déjà voté
        $stmt = $pdo->prepare('SELECT id FROM votes WHERE user_id = ?');
        $stmt->execute([$userId]);

        if ($stmt->fetch()) {
            $message = 'Vous avez déjà voté.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO votes (user_id, choix) VALUES (?, ?)');
            $stmt->execute([$userId, $choix]);
            $message = 'Merci pour votre vote !';
        }
    } else {
        $message = 'Choix invalide.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Vote</title>
</head>
<body>
<h1>Vote</h1>

<?php if ($message): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="post">
    <button type="submit" name="choix" value="oui">voter oui</button>
    <button type="submit" name="choix" value="non">voter non</button>
</form>

<p><a href="resultats.php">Voir les résultats</a></p>
</body>
</html>