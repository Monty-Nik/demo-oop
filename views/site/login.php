<h1>Авторизация</h1>
<?php if (!app()->auth::check()): ?>
    <form method="post">
        <label>Логин: <input type="text" name="login" required></label><br><br>
        <label>Пароль: <input type="password" name="password" required></label><br><br>
        <button type="submit" class="btn">Войти</button>
    </form>
<?php endif; ?>