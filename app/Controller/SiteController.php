<?php
namespace Controller;

use Model\User;
use Src\Auth\Auth;
use Src\Request;
use Src\View;

class SiteController
{
    public function index(): string
    {
        return new View('site.index');
    }

    public function hello(): string
    {
        return new View('site.hello', ['message' => 'Добро пожаловать в систему учета помещений УМУ']);
    }

    public function login(Request $request): string
    {
        if ($request->method === 'POST') {
            if (Auth::attempt($request->all())) {
                app()->route->redirect('/');
            }
            return new View('site.login', ['message' => 'Неправильные логин или пароль']);
        }
        return new View('site.login');
    }

    public function signup(Request $request): string
    {
        if ($request->method === 'POST') {
            User::create($request->all());
            app()->route->redirect('/login');
        }
        return new View('site.signup');
    }

    public function logout(): void
    {
        Auth::logout();
        app()->route->redirect('/');
    }

    public function accessDenied(): string
    {
        return new View('site.access-denied');
    }
}