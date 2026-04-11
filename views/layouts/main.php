<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Учет помещений - УМУ</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        header { background: #2c3e50; color: white; padding: 1rem; }
        nav a { color: white; margin-right: 1rem; text-decoration: none; }
        nav a:hover { text-decoration: underline; }
        main { padding: 2rem; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
        .btn { display: inline-block; padding: 5px 10px; background: #3498db; color: white; text-decoration: none; border-radius: 3px; }
        .btn-danger { background: #e74c3c; }
        .btn-success { background: #27ae60; }
        .stats { font-size: 1.2em; margin: 20px 0; padding: 15px; background: #ecf0f1; border-radius: 5px; }
    </style>
</head>
<body>
<header>
    <nav>
        <a href="<?= app()->route->getUrl('/') ?>">Главная</a>
        <a href="<?= app()->route->getUrl('/search/buildings') ?>">Поиск зданий</a>
        <a href="<?= app()->route->getUrl('/search/premises') ?>">Поиск помещений</a>
        <a href="<?= app()->route->getUrl('/buildings') ?>">Здания</a>
        <a href="<?= app()->route->getUrl('/statistics') ?>">Статистика</a>
        <?php if (app()->auth::check() && app()->auth::user()->isAdmin()): ?>
            <a href="<?= app()->route->getUrl('/users') ?>">Сотрудники</a>
        <?php endif; ?>
        <?php if (app()->auth::check() && (app()->auth::user()->isDeanery() || app()->auth::user()->isAdmin())): ?>
            <a href="<?= app()->route->getUrl('/buildings/create') ?>">Добавить здание</a>
            <a href="<?= app()->route->getUrl('/premises/create') ?>">Добавить помещение</a>
        <?php endif; ?>
        <?php if (app()->auth::check()): ?>
            <a href="<?= app()->route->getUrl('/logout') ?>">Выход (<?= app()->auth::user()->name ?>)</a>
        <?php else: ?>
            <a href="<?= app()->route->getUrl('/login') ?>">Вход</a>
        <?php endif; ?>
    </nav>
</header>
<main>
    <?= $content ?? '' ?>
</main>
</body>
</html>