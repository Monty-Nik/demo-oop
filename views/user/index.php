<h1>Сотрудники деканата</h1>
<a href="<?= app()->route->getUrl('/users/create') ?>" class="btn">Добавить сотрудника</a>

<table>
    <thead><tr><th>ID</th><th>Имя</th><th>Логин</th><th>Роль</th><th>Действия</th></tr></thead>
    <tbody>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user->id ?></td>
            <td><?= $user->name ?></td>
            <td><?= $user->login ?></td>
            <td><?= $user->role === 'admin' ? 'Администратор' : 'Сотрудник деканата' ?></td>
            <td>
                <?php if ($user->id !== app()->auth::user()->id): ?>
                    <a href="<?= app()->route->getUrl('/users/delete/' . $user->id) ?>" class="btn btn-danger" onclick="return confirm('Удалить?')">Удалить</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>