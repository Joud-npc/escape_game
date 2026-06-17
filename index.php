<?php
require_once 'db.php';

$allowed_sort = ['asc' => 'ASC', 'desc' => 'DESC'];
$sort_key = isset($_GET['sort']) && array_key_exists($_GET['sort'], $allowed_sort) ? $_GET['sort'] : 'asc';
$sort_sql = $allowed_sort[$sort_key];

$stmt = $pdo->query('
    SELECT 
        q.id,
        q.question,
        COUNT(a.id) as total,
        COALESCE(ROUND(SUM(a.is_correct) / NULLIF(COUNT(a.id), 0) * 100), 0) as percent
    FROM questions q
    LEFT JOIN answers a ON a.question_id = q.id
    GROUP BY q.id, q.question
    ORDER BY percent ' . $sort_sql
);
$questions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste des questions</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Questions de l'escape game</h1>
        <a href="add.php" class="btn btn-primary">+ Ajouter une question</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">

            <div class="d-flex gap-2 p-3 border-bottom">
                <span class="text-muted small align-self-center">Trier par taux de réussite :</span>
                <a href="index.php?sort=asc" class="btn btn-sm <?= $sort_key === 'asc' ? 'btn-secondary' : 'btn-outline-secondary' ?>">
                    Croissant ↑
                </a>
                <a href="index.php?sort=desc" class="btn btn-sm <?= $sort_key === 'desc' ? 'btn-secondary' : 'btn-outline-secondary' ?>">
                    Décroissant ↓
                </a>
            </div>

            <?php if (empty($questions)): ?>
                <p class="text-muted text-center py-5">Aucune question pour l'instant.</p>
            <?php else: ?>
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Question</th>
                            <th class="text-center" style="width: 160px">Taux de réussite</th>
                            <th class="text-center" style="width: 80px">Tentatives</th>
                            <th style="width: 180px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($questions as $q): ?>
                            <tr>
                                <td class="align-middle">
                                    <?= htmlspecialchars($q['question']) ?>
                                </td>
                                <td class="text-center align-middle">
                                    <span class="badge <?= $q['percent'] >= 50 ? 'bg-success' : 'bg-danger' ?> fs-6">
                                        <?= $q['percent'] ?>%
                                    </span>
                                </td>
                                <td class="text-center align-middle text-muted small">
                                    <?= (int)$q['total'] ?>
                                </td>
                                <td class="text-end align-middle">
                                    <a href="answer.php?id=<?= $q['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        Répondre
                                    </a>
                                    <a href="delete.php?id=<?= $q['id'] ?>" class="btn btn-sm btn-outline-danger">
                                        Supprimer
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

        </div>
    </div>

</div>
</body>
</html>