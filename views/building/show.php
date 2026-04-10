<h1><?= $building->name ?></h1>
<p><strong>Адрес:</strong> <?= $building->address ?></p>

<div class="stats">
    <strong>Статистика по зданию:</strong><br>
    Общая площадь: <?= $totalArea ?> м²<br>
    Всего посадочных мест: <?= $totalSeats ?>
</div>

<h2>Помещения</h2>
<table>
    <thead><tr><th>№/Название</th><th>Тип</th><th>Площадь</th><th>Посадочных мест</th></tr></thead>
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