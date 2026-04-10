<h1>Добавить помещение</h1>
<form method="post" action="<?= app()->route->getUrl('/premises/store') ?>">
    <label>Название/номер: <input type="text" name="name" required></label><br><br>
    <label>Тип помещения:
        <select name="type" required>
            <?php foreach ($types as $key => $type): ?>
                <option value="<?= $key ?>"><?= $type ?></option>
            <?php endforeach; ?>
        </select>
    </label><br><br>
    <label>Площадь (м²): <input type="number" step="0.01" name="area" required></label><br><br>
    <label>Посадочных мест: <input type="number" name="seats" value="0"></label><br><br>
    <label>Здание:
        <select name="building_id" required>
            <?php foreach ($buildings as $building): ?>
                <option value="<?= $building->id ?>"><?= $building->name ?></option>
            <?php endforeach; ?>
        </select>
    </label><br><br>
    <button type="submit" class="btn btn-success">Сохранить</button>
    <a href="<?= app()->route->getUrl('/buildings') ?>" class="btn">Отмена</a>
</form>