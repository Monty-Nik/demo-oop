<?php

namespace tests;

use PHPUnit\Framework\TestCase;
use Request;
use Site;
use Src;
use User;

class SiteTest extends TestCase
{
    //Настройка конфигурации окружения
    protected function setUp(): void
    {
        //Установка переменной среды
        $_SERVER['DOCUMENT_ROOT'] = '/var/www';

        $GLOBALS['app'] = new \Src\Application(new \Src\Settings([
            'app' => include $_SERVER['DOCUMENT_ROOT'] . '/config/app.php',
            'db' => include $_SERVER['DOCUMENT_ROOT'] . '/config/db.php',
            'path' => include $_SERVER['DOCUMENT_ROOT'] . '/config/path.php',
        ]));

        if (!function_exists('app')) {
            function app() {
                return $GLOBALS['app'];
            }
        }
    }

    //Метод, возвращающий набор тестовых данных
    public function testSignup(string $httpMethod, array $userData, string $message): void
    {
        // Ваша логика теста
        if ($userData['login'] === 'login is busy') {
            $userData['login'] = User::get()->first()->login;
        }

        $request = $this->createMock(Request::class);
        $request->expects($this->any())
            ->method('all')
            ->willReturn($userData);
        $request->method = $httpMethod;

        $result = (new Site())->signup($request);

        if (!empty($result)) {
            $pattern = '/' . preg_quote($message, '/') . '/';
            $this->expectOutputRegex($pattern);
        } else {
            $this->assertTrue((bool)User::where('login', $userData['login'])->count());
            User::where('login', $userData['login'])->delete();
            $this->assertContains($message, xdebug_get_headers());
        }
    }

    public function additionProvider(): array
    {
        return [
            ['GET', ['name' => '', 'login' => '', 'password' => ''], '<h3></h3>'],
            ['POST', ['name' => '', 'login' => '', 'password' => ''], '<h3>{"name":["Поле name пусто"],"login":["Поле login пусто"],"password":["Поле password пусто"]}</h3>'],
            ['POST', ['name' => 'admin', 'login' => 'login is busy', 'password' => 'admin'], '<h3>{"login":["Поле login должно быть уникально"]}</h3>'],
            ['POST', ['name' => 'admin', 'login' => md5(time()), 'password' => 'admin'], 'Location: /pop-it-mvc/hello'],
        ];
    }
}