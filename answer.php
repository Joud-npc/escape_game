<?php
require_once 'db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare('SELECT * FROM questions WHERE id = ?');
$stmt->execute([$id]);
$question = $stmt->fetch();

if (!$question) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('
    SELECT 
        COUNT(*) as total,
        SUM(is_correct) as correct
    FROM answers 
    WHERE question_id = ?
');
$stmt->execute([$id]);
$stats = $stmt->fetch();

$percent = 0;
if ($stats['total'] > 0) {
    $percent = round($stats['correct'] / $stats['total'] * 100);
}

$correct = false;
$submitted = false;
$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted = true;
    $user_answer = trim($_POST['answer'] ?? '');

    if ($user_answer === '') {
        $error = true;
    } else {
        $correct = strcasecmp($user_answer, $question['expected_answer']) === 0;

        $stmt = $pdo->prepare('INSERT INTO answers (question_id, is_correct) VALUES (?, ?)');
        $stmt->execute([$id, $correct ? 1 : 0]);

        $stmt = $pdo->prepare('
            SELECT 
                COUNT(*) as total,
                SUM(is_correct) as correct
            FROM answers 
            WHERE question_id = ?
        ');
        $stmt->execute([$id]);
        $stats = $stmt->fetch();
        $percent = round($stats['correct'] / $stats['total'] * 100);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Répondre à la question</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h1 class="h4 mb-1">Énigme</h1>
                    <p class="text-muted mb-3">
                        Taux de réussite : 
                        <span class="badge <?= $percent >= 50 ? 'bg-success' : 'bg-danger' ?>">
                            <?= $percent ?>%
                        </span>
                        <span class="text-muted small">(<?= (int)$stats['total'] ?> tentative<?= $stats['total'] > 1 ? 's' : '' ?>)</span>
                    </p>

                    <p class="fs-5 fw-bold"><?= htmlspecialchars($question['question']) ?></p>

                    <?php if ($submitted && !$error): ?>
                        <?php if ($correct): ?>
                            <div class="alert alert-success mt-3">
                                <?= htmlspecialchars($question['success_message']) ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-danger mt-3">
                                <?= htmlspecialchars($question['failure_message']) ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-warning mt-3">Veuillez entrer une réponse.</div>
                    <?php endif; ?>

                    <?php if (!$correct): ?>
                        <form method="POST" action="answer.php?id=<?= $id ?>" class="mt-3">
                            <div class="mb-3">
                                <label for="answer" class="form-label">Votre réponse</label>
                                <input 
                                    type="text" 
                                    name="answer" 
                                    id="answer" 
                                    class="form-control" 
                                    placeholder="Entrez votre réponse..."
                                    autocomplete="off"
                                >
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Valider</button>
                        </form>
                    <?php endif; ?>

                    <div class="mt-4">
                        <a href="index.php" class="text-muted small">← Retour à la liste</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>