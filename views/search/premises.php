
<?php
if (!isset($types)) {
    $types = \Model\Premise::getTypes();
}
if (!isset($buildings)) {
    $buildings = \Model\Building::all();
}
if (!isset($query)) {
    $query = [];
}
?>
<h1>Поиск помещений</h1>

<form method="get" action="<?= app()->route->getUrl('/search/premises') ?>">
    <label>Название/номер:
        <input type="text" name="name" value="<?= htmlspecialchars($query['name'] ?? '') ?>">
    </label><br><br>

    <label>Тип помещения:
        <select name="type">
            <option value="">Все</option>
            <?php foreach ($types as $key => $type): ?>
                <option value="<?= $key ?>" <?= (($query['type'] ?? '') === $key) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($type) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label><br><br>

    <label>Здание:
        <select name="building_id">
            <option value="">Все</option>
            <?php foreach ($buildings as $building): ?>
                <option value="<?= $building->id ?>" <?= (($query['building_id'] ?? '') == $building->id) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($building->name) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label><br><br>

    <label>Мин. площадь (м²):
        <input type="number" step="0.01" name="min_area" value="<?= htmlspecialchars($query['min_area'] ?? '') ?>">
    </label><br><br>

    <button type="submit" class="btn">Искать</button>
    <a href="<?= app()->route->getUrl('/search/premises') ?>" class="btn">Сбросить</a>
</form>

<?php if (isset($premises)): ?>
    <h2>Результаты поиска (найдено: <?= count($premises) ?>)</h2>

    <?php if (count($premises) > 0): ?>
        <table border="1" cellpadding="8" style="border-collapse: collapse; width: 100%;">
            <thead>
            <tr>
                <th>Название</th>
                <th>Тип</th>
                <th>Площадь</th>
                <th>Посадочных мест</th>
                <th>Здание</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($premises as $premise): ?>
                <tr>
                    <td><?= htmlspecialchars($premise->name) ?></td>
                    <td><?= htmlspecialchars($types[$premise->type] ?? $premise->type) ?></td>
                    <td><?= $premise->area ?> м²</td>
                    <td><?= $premise->seats ?></td>
                    <td><?= htmlspecialchars($premise->building->name ?? '—') ?></td>
                    <td>
                        <a href="<?= app()->route->getUrl('/buildings/' . $premise->building_id) ?>" class="btn">
                            К зданию
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="color: gray;">Помещений не найдено</p>
    <?php endif; ?>
<?php endif; ?>