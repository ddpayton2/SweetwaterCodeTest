<?php global $categories;
require_once 'SweetwaterData.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Comments</title>
</head>
<body>

<main class="dashboard-grid">

    <?php foreach ($categories as $categoryName => $comments): ?>
    <section class="category-card">

        <header class="card-header">
            <h2><?= $categoryName ?></h2>
        </header>

        <div class="card-body">
            <?php if (empty($comments)): ?>
            <p class="empty-message">No comments found.</p>
            <?php else: ?>
            <ul class="comment-list">
                <?php foreach ($comments as $comment): ?>
                <li class="comment-item"><?= $comment ?></li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>

    </section>
    <?php endforeach; ?>

</main>

</body>
</html>