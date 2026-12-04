<?php include __DIR__ . '/layout/header.php'; ?>
 
<!-- Форма пошуку -->
<form method="get" class="row g-2 mb-4">
    <div class="col">
        <input type="text" name="q" class="form-control"
               placeholder="Пошук за назвою..."
               value="<?= htmlspecialchars($query) ?>">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Шукати</button>
    </div>
</form>
 
<?php if (!$posts): ?>
    <div class="alert alert-warning">
        Нічого не знайдено за запитом «<?= htmlspecialchars($query) ?>».
    </div>
<?php endif; ?>
 
<!-- Пости у вигляді Bootstrap-карток -->
<div class="row g-4">
<?php foreach ($posts as $post): ?>
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="card-title h5"><?= htmlspecialchars($post->title) ?></h2>
                <div class="card-text"><?= $parsedown->text($post->content) ?></div>
            </div>
            <div class="card-footer text-muted small">
                Створено: <?= date('d.m.Y', strtotime($post->date)) ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
 
<?php include __DIR__ . '/layout/footer.php'; ?>
