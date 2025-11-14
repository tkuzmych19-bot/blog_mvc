<?php include __DIR__ . '/layout/header.php'; ?>

<?php foreach ($posts as $post): ?>
  <article>
    <h2><?php echo htmlspecialchars($post->title); ?></h2>
    <p><small>Дата: <?php echo htmlspecialchars($post->date); ?></small></p>
    <p><?php echo nl2br(htmlspecialchars($post->content)); ?></p>
  </article>
<?php endforeach; ?>

<?php include __DIR__ . '/layout/footer.php'; ?>
