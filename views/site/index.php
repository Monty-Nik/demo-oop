<h1>Система учета площади помещений</h1>
<p>Учебно-методическое управление</p>

<div class="stats">
    <h3>Быстрый доступ:</h3>
    <ul>
        <li><a href="<?= app()->route->getUrl('/buildings') ?>">Список зданий</a></li>
        <li><a href="<?= app()->route->getUrl('/statistics') ?>">Общая статистика</a></li>
        <?php if (app()->auth::check() && (app()->auth::user()->isDeanery() || app()->auth::user()->isAdmin())): ?>
            <li><a href="<?= app()->route->getUrl('/buildings/create') ?>">Добавить здание</a></li>
            <li><a href="<?= app()->route->getUrl('/premises/create') ?>">Добавить помещение</a></li>
        <?php endif; ?>
    </ul>
</div>