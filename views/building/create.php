<h1>Добавить новое здание</h1>
<form method="post" action="<?= app()->route->getUrl('/buildings/store') ?>">
    <label>Название: <input type="text" name="name" required></label><br><br>
    <label>Адрес: <input type="text" name="address" required></label><br><br>
    <button type="submit" class="btn btn-success">Сохранить</button>
    <a href="<?= app()->route->getUrl('/buildings') ?>" class="btn">Отмена</a>
</form>