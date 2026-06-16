<?php
// Démarre la session pour conserver les films entre les pages.
session_start();

// Crée le tableau des films s'il n'existe pas encore.
if (!isset($_SESSION['movies'])) {
    $_SESSION['movies'] = [];
}

// Variables pour les messages et les valeurs du formulaire.
$message = '';
$errors = [];
$title = '';
$director = '';
$year = '';
$synopsis = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Le formulaire a été envoyé pour ajouter un nouveau film.
    if (isset($_POST['add'])) {
        $title = trim((string) ($_POST['title'] ?? ''));
        $director = trim((string) ($_POST['director'] ?? ''));
        $year = trim((string) ($_POST['year'] ?? ''));
        $synopsis = trim((string) ($_POST['synopsis'] ?? ''));

        // Vérifie que les champs essentiels ne sont pas vides.
        if ($title === '') {
            $errors[] = 'Le titre est obligatoire.';
        }
        if ($director === '') {
            $errors[] = 'Le réalisateur est obligatoire.';
        }
        if ($year === '') {
            $errors[] = 'L\'année de sortie est obligatoire.';
        } elseif (!ctype_digit($year) || (int) $year < 1900 || (int) $year > 2026) {
            $errors[] = 'L\'année doit être un nombre entre 1900 et 2026.';
        }
        if ($synopsis === '') {
            $errors[] = 'Le synopsis est obligatoire.';
        }

        // Si tout est bon, on ajoute le film en session.
        if (empty($errors)) {
            $_SESSION['movies'][] = [
                'title' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
                'director' => htmlspecialchars($director, ENT_QUOTES, 'UTF-8'),
                'year' => (int) $year,
                'synopsis' => htmlspecialchars($synopsis, ENT_QUOTES, 'UTF-8'),
            ];
            // Redirection pour effacer le formulaire après l'ajout.
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }
    }

    // Suppression d'un film si l'utilisateur a cliqué sur Supprimer.
    if (isset($_POST['delete'], $_POST['id'])) {
        $deleteId = (int) $_POST['id'];
        if (isset($_SESSION['movies'][$deleteId])) {
            array_splice($_SESSION['movies'], $deleteId, 1);
        }
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

// Récupère la liste des films pour l'affichage.
$movies = $_SESSION['movies'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vidéothèque basique</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f4f4f9; }
        .container { max-width: 900px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 12px rgba(0,0,0,0.08); }
        h1, h2 { color: #333; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], input[type="number"], textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        button, .btn { background: #007bff; color: white; border: none; padding: 10px 14px; border-radius: 4px; cursor: pointer; text-decoration: none; }
        button:hover, .btn:hover { background: #0056b3; }
        .btn-danger { background: #dc3545; }
        .message { padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; }
        .message.error { background: #f8d7da; color: #721c24; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #007bff; color: white; }
        .actions form { display: inline-block; margin: 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Vidéothèque basique</h1>

        <?php if (!empty($errors)): ?>
            <div class="message error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <h2>Ajouter un film</h2>
        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
            <label for="title">Titre</label>
            <input type="text" id="title" name="title" value="<?php echo $title; ?>" required>

            <label for="director">Réalisateur</label>
            <input type="text" id="director" name="director" value="<?php echo $director; ?>" required>

            <label for="year">Année</label>
            <input type="number" id="year" name="year" value="<?php echo $year; ?>" min="1900" max="2026" required>

            <label for="synopsis">Synopsis</label>
            <textarea id="synopsis" name="synopsis" rows="4" required><?php echo $synopsis; ?></textarea>

            <button type="submit" name="add">Ajouter</button>
        </form>

        <h2>Liste des films</h2>
        <?php if (empty($movies)): ?>
            <p>Aucun film enregistré.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Réalisateur</th>
                        <th>Année</th>
                        <th>Synopsis</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($movies as $index => $movie): ?>
                        <tr>
                            <td><?php echo $movie['title']; ?></td>
                            <td><?php echo $movie['director']; ?></td>
                            <td><?php echo $movie['year']; ?></td>
                            <td><?php echo nl2br($movie['synopsis']); ?></td>
                            <td class="actions">
                                <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" onsubmit="return confirm('Supprimer ce film ?');">
                                    <input type="hidden" name="id" value="<?php echo $index; ?>">
                                    <button type="submit" name="delete" class="btn btn-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>

