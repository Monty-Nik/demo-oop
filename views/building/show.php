<h1><?= $building->name ?></h1>
<p><strong>Адрес:</strong> <?= $building->address ?></p>

<?php if (app()->auth::check() && (app()->auth::user()->isDeanery() || app()->auth::user()->isAdmin())): ?>
    <div style="margin: 10px 0;">
        <a href="<?= app()->route->getUrl('/buildings/' . $building->id . '/upload-image') ?>" class="btn">Добавить изображение</a>
    </div>
<?php endif; ?>

<?php if ($building->images->count() > 0): ?>
    <div style="margin: 20px 0;">
        <h3>Изображения здания:</h3>
        <div style="display: flex; flex-wrap: wrap; gap: 20px;">
            <?php foreach ($building->images as $image): ?>
                <div style="border: 1px solid #ddd; padding: 10px; text-align: center; <?= $image->is_main ? 'border: 3px solid gold;' : '' ?>">
                    <img src="<?= $image->image_path ?>" alt="Фото здания" style="max-width: 200px; max-height: 150px;">
                    <div style="margin-top: 5px;">
                        <?php if ($image->is_main): ?>
                            <span style="color: gold;">★ Главное</span>
                        <?php endif; ?>
                        <?php if (app()->auth::check() && (app()->auth::user()->isDeanery() || app()->auth::user()->isAdmin())): ?>
                            <br>
                            <?php if (!$image->is_main): ?>
                                <a href="<?= app()->route->getUrl('/image/set-main/' . $image->id . '?building_id=' . $building->id) ?>" class="btn">Сделать главным</a>
                            <?php endif; ?>
                            <a href="<?= app()->route->getUrl('/image/delete/' . $image->id . '?building_id=' . $building->id) ?>" class="btn btn-danger" onclick="return confirm('Удалить изображение?')">Удалить</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<div class="stats">
    <strong>Статистика по зданию:</strong><br>
    Общая площадь: <?= $building->premises->sum('area') ?> м²<br>
    Всего посадочных мест: <?= $building->premises->sum('seats') ?>
</div>

<h2>Помещения</h2>
<table>
    <thead>
    <tr><th>№/Название</th><th>Тип</th><th>Площадь</th><th>Посадочных мест</th></tr>
    </thead>
    <tbody>
    <?php foreach ($building->premises as $premise): ?>
        <tr>
            <td><?= $premise->name ?></td>
            <td><?= $premise->type ?></td>
            <td><?= $premise->area ?> м²</td>
            <td><?= $premise->seats ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<a href="<?= app()->route->getUrl('/buildings') ?>" class="btn">Назад к списку</a>