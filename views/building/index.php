<h1>Здания</h1>
<?php if ($isAdmin || true): ?>
    <a href="<?= app()->route->getUrl('/buildings/create') ?>" class="btn">Добавить здание</a>
<?php endif; ?>

<table>
    <thead>
    <tr><th>Название</th><th>Адрес</th><th>Помещений</th><th>Общая площадь</th><th>Посадочных мест</th><th>Действия</th></tr>
    </thead>
    <tbody>
    <?php foreach ($buildings as $building): ?>
        <tr>
            <td><?= $building->name ?></td>
            <td><?= $building->address ?></td>
            <td><?= $building->premises->count() ?></td>
            <td><?= $building->total_area ?> м²</td>
            <td><?= $building->total_seats ?></td>
            <td><a href="<?= app()->route->getUrl('/buildings/' . $building->id) ?>" class="btn">Подробнее</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>