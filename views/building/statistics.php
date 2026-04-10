<h1>Общая статистика по учебному заведению</h1>

<div class="stats">
    <strong>Итого по всем зданиям:</strong><br>
    Общая площадь всех помещений: <?= $totalAllArea ?> м²<br>
    Общее количество посадочных мест: <?= $totalAllSeats ?>
</div>

<h2>Детализация по зданиям</h2>
<table>
    <thead><tr><th>Здание</th><th>Адрес</th><th>Площадь (м²)</th><th>Посадочных мест</th></tr></thead>
    <tbody>
    <?php foreach ($buildings as $building): ?>
        <tr>
            <td><?= $building->name ?></td>
            <td><?= $building->address ?></td>
            <td><?= $building->total_area ?></td>
            <td><?= $building->total_seats ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<a href="<?= app()->route->getUrl('/buildings') ?>" class="btn">К списку зданий</a>