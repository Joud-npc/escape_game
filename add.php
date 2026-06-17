<?php
require_once 'db.php';

$link = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = trim($_POST['question'] ?? '');
    $expected_answer = trim($_POST['expected_answer'] ?? '');
    $success_message = trim($_POST['success_message'] ?? '');
    $failure_message = trim($_POST['failure_message'] ?? '');

    if ($question === '' || $expected_answer === '' || $success_message === '' || $failure_message === '') {
        $error = "Tous les champs sont obligatoires.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO questions (question, expected_answer, success_message, failure_message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$question, $expected_answer, $success_message, $failure_message]);
        $id = $pdo->lastInsertId();

        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $path = dirname($_SERVER['PHP_SELF']);
        $link = $protocol . '://' . $host . $path . '/answer.php?id=' . $id;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter une question</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">➕ Ajouter une question</h1>
                <a href="index.php" class="btn btn-outline-secondary">← Liste des questions</a>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($link): ?>
                <div class="alert alert-success">
                    <h5 class="alert-heading">✅ Question ajoutée avec succès !</h5>
                    <p>Voici le lien à partager :</p>
                    <div class="input-group">
                        <input type="text" class="form-control" value="<?= htmlspecialchars($link) ?>" readonly>
                    </div>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="question" class="form-label fw-semibold">Question</label>
                            <textarea class="form-control" id="question" name="question" rows="3" placeholder="Écrivez votre énigme ici..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="expected_answer" class="form-label fw-semibold">Réponse attendue</label>
                            <input type="text" class="form-control" id="expected_answer" name="expected_answer" placeholder="La bonne réponse..." required>
                            <div class="form-text">La comparaison est insensible à la casse.</div>
                        </div>

                        <div class="mb-3">
                            <label for="success_message" class="form-label fw-semibold">Message de succès</label>
                            <textarea class="form-control" id="success_message" name="success_message" rows="2" placeholder="Bravo ! Vous avez trouvé..." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="failure_message" class="form-label fw-semibold">Message de mauvaise réponse</label>
                            <textarea class="form-control" id="failure_message" name="failure_message" rows="2" placeholder="Ce n'est pas la bonne réponse..." required></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Ajouter la question</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>