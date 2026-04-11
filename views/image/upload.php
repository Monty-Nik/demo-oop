<h1>Загрузка изображения для здания: <?= $building->name ?></h1>

<?php if (isset($_SESSION['errors'])): ?>
    <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 20px;">
        <strong>Ошибки валидации:</strong>
        <ul>
            <?php foreach ($_SESSION['errors'] as $field => $errors): ?>
                <?php foreach ($errors as $error): ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php unset($_SESSION['errors']); ?>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" action="<?= app()->route->getUrl('/image/upload') ?>">
    <input type="hidden" name="csrf_token" value="<?= app()->auth::generateCSRF() ?>">
    <input type="hidden" name="building_id" value="<?= $building->id ?>">

    <label>Изображение: <input type="file" name="image" accept="image/*" required></label><br><br>
    <button type="submit" class="btn btn-success">Загрузить</button>
    <a href="<?= app()->route->getUrl('/buildings/' . $building->id) ?>" class="btn">Отмена</a>
</form>

<p><strong>Рекомендации:</strong> загружайте изображения в формате JPG, PNG или GIF. Максимальный размер не ограничен.</p>