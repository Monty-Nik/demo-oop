<?php

namespace Src;

use Error;

class Settings
{
    private array $_settings;

    public function __construct(array $settings = [])
    {
        $this->_settings = $settings;
    }

    public function __get($key)
    {
        if (array_key_exists($key, $this->_settings)) {
            return $this->_settings[$key];
        }
        throw new Error('Accessing a non-existent property');
    }

    public function getRootPath(): string
    {
        return $this->path['root'] ?? '';
    }

    /**
     * Получение настроек подключения к базе данных
     *
     * @return array
     */
    public function getDbSetting(): array
    {
        // Проверяем, есть ли настройки БД в переданном массиве
        if (isset($this->_settings['db']) && is_array($this->_settings['db'])) {
            return $this->_settings['db'];
        }

        // Если нет — загружаем из файла config/db.php
        $dbConfigPath = __DIR__ . '/../../config/db.php';
        if (file_exists($dbConfigPath)) {
            $dbConfig = require $dbConfigPath;
            if (is_array($dbConfig)) {
                return $dbConfig;
            }
        }

        // Настройки по умолчанию (если файл не найден)
        return [
            'driver' => 'mysql',
            'host' => 'localhost',
            'port' => 3307,
            'database' => 'mvc',
            'username' => 'root',
            'password' => '',
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
        ];
    }

    public function getViewsPath(): string
    {
        return '/' . ($this->path['views'] ?? '');
    }
    public function getRoutePath(): string
    {
        return '/' . $this->path['routes'] ?? '';
    }

    public function getAuthClassName(): string
    {
        return $this->app['auth'] ?? '';
    }

    public function getIdentityClassName(): string
    {
        return $this->app['identity'] ?? '';
    }

    public function removeAppMiddleware(string $key): void
    {
        unset($this->_settings['app']['routeAppMiddleware'][$key]);
    }

}