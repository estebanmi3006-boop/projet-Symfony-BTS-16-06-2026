<?php
session_start();

if (!isset($_SESSION['films'])) {
    $_SESSION['films'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim((string) ($_POST['title'] ?? ''));
    $synopsis = trim((string) ($_POST['synopsis'] ?? ''));
    $director = trim((string) ($_POST['director'] ?? ''));
    $year = trim((string) ($_POST['year'] ?? ''));

    if ($title !== '') {
        $_SESSION['films'][] = [
            'title' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
            'synopsis' => htmlspecialchars($synopsis, ENT_QUOTES, 'UTF-8'),
            'director' => htmlspecialchars($director, ENT_QUOTES, 'UTF-8'),
            'year' => htmlspecialchars($year, ENT_QUOTES, 'UTF-8'),
        ];
    }

    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

$films = $_SESSION['films'];
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste de films</title>
</head>
<body>
    <h1>Liste de films</h1>

    <form method="post" action="">
        <label for="title">Titre :</label><br>
        <input type="text" id="title" name="title" required><br><br>

        <label for="director">Réalisateur :</label><br>
        <input type="text" id="director" name="director"><br><br>

        <label for="year">Année :</label><br>
        <input type="text" id="year" name="year"><br><br>

        <label for="synopsis">Synopsis :</label><br>
        <textarea id="synopsis" name="synopsis" rows="3"></textarea><br><br>

        <button type="submit">Ajouter</button>
    </form>

    <h2>Films ajoutés</h2>
    <ul>
        <?php if (empty($films)): ?>
            <li>Aucun film pour l'instant.</li>
        <?php else: ?>
            <?php foreach ($films as $film): ?>
                <li>
                    <strong><?php echo $film['title']; ?></strong>
                    <?php if ($film['director'] !== ''): ?> — <?php echo $film['director']; ?><?php endif; ?>
                    <?php if ($film['year'] !== ''): ?> (<?php echo $film['year']; ?>)<?php endif; ?>
                    <?php if ($film['synopsis'] !== ''): ?>
                        <div><?php echo nl2br($film['synopsis']); ?></div>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        <?php endif; ?>
    </ul>
</body>
</html>è:oçl;p_)<à
