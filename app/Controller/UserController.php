<?php
namespace Controller;

use Model\User;
use Src\Auth\Auth;
use Src\Request;
use Src\View;

class UserController
{
    // Список сотрудников деканата
    public function index(): string
    {
        $users = collection(User::all()->toArray());

        // Группировка пользователей по ролям
        $grouped = $users->groupBy('role');

        return (new View())->render('user.index', [
            'users' => $users->toArray(),
            'grouped' => $grouped->toArray()
        ]);

    }

    // Форма добавления сотрудника деканата (только админ)
    public function createForm(): string
    {
        return (new View())->render('user.create');
    }

    // Сохранение нового сотрудника
    public function store(Request $request): void
    {
        User::create($request->all());
        app()->route->redirect('/users');
    }

    // Удаление пользователя
    public function delete(Request $request): void
    {
        User::find($request->id)->delete();
        app()->route->redirect('/users');
    }
}