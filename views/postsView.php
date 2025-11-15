<?php 
// views/postsView.php
include 'views/layout/header.php'; 
?>

<div class="container">

    <div class="row justify-content-center mb-5">
        <div class="col-lg-8 col-md-10">
            <form method="GET" class="d-flex shadow-sm">
                <input type="text" name="search" placeholder="Пошук постів..." 
                       class="form-control form-control-lg border-0"
                       value="<?= htmlspecialchars($query ?? '') ?>">
                <button type="submit" class="btn btn-primary">Пошук</button>
            </form>
        </div>
    </div>

    <?php if (empty($posts)): ?>
        <div class="row justify-content-center">
             <div class="col-lg-8 col-md-10">
                <div class="alert alert-warning text-center" role="alert">
                    Нічого не знайдено за запитом "<?= htmlspecialchars($query ?? '') ?>".
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <?php foreach ($posts as $post): ?>
                <div class="card mb-4 shadow">
                    <div class="card-header bg-white">
                        <h2 class="h4 text-primary mb-0"><?= htmlspecialchars($post->title) ?></h2>
                    </div>
                    <div class="card-body">
                        <div class="card-text">
                            <?= $post->content ?> 
                        </div>
                    </div>
                    <div class="card-footer text-end bg-light">
                        <p class="post-date mb-0">Опубліковано: <?= htmlspecialchars($post->date) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>