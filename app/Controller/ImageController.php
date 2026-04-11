<?php
namespace Controller;

use Model\Building;
use Model\BuildingImage;
use Src\Request;
use Src\View;
use Src\Validator\Validator;

class ImageController
{
    // Форма загрузки изображения для здания
    public function uploadForm(Request $request): string
    {
        $building = Building::find($request->id);
        return (new View())->render('image.upload', ['building' => $building]);
    }

    // Обработка загрузки изображения
    public function upload(Request $request): void
    {
        // Валидация
        $validator = new Validator(
            array_merge($request->all(), ['image' => $_FILES['image'] ?? null]),
            [
                'building_id' => ['required', 'number', 'positive'],
                'image' => ['file', 'image']
            ],
            [
                'required' => 'Поле :field обязательно',
                'number' => 'Поле :field должно быть числом',
                'positive' => 'Поле :field должно быть положительным',
                'file' => 'Необходимо загрузить файл',
                'image' => 'Файл должен быть изображением (jpg, png, gif)'
            ]
        );

        if ($validator->fails()) {
            $_SESSION['errors'] = $validator->errors();
            app()->route->redirect('/buildings/' . $request->building_id . '/upload-image');
            return;
        }

        // Обработка загруженного файла
        $file = $_FILES['image'];
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/buildings/';

        // Создаем директорию, если её нет
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Генерируем уникальное имя файла
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = time() . '_' . uniqid() . '.' . $extension;
        $uploadPath = $uploadDir . $filename;

        // Перемещаем загруженный файл
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            // Проверяем, есть ли уже главное изображение
            $hasMain = BuildingImage::where('building_id', $request->building_id)
                ->where('is_main', 1)
                ->exists();

            BuildingImage::create([
                'building_id' => $request->building_id,
                'image_path' => '/uploads/buildings/' . $filename,
                'is_main' => !$hasMain ? 1 : 0
            ]);
        }

        app()->route->redirect('/buildings/' . $request->building_id);
    }

    // Удаление изображения
    public function delete(Request $request): void
    {
        $image = BuildingImage::find($request->id);
        if ($image) {
            // Удаляем файл с диска
            $filePath = $_SERVER['DOCUMENT_ROOT'] . $image->image_path;
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $image->delete();
        }
        app()->route->redirect('/buildings/' . $request->building_id);
    }

    // Установка главного изображения
    public function setMain(Request $request): void
    {
        // Сбрасываем все is_main для этого здания
        BuildingImage::where('building_id', $request->building_id)
            ->update(['is_main' => 0]);

        // Устанавливаем новое главное изображение
        BuildingImage::where('id', $request->id)
            ->update(['is_main' => 1]);

        app()->route->redirect('/buildings/' . $request->building_id);
    }
}