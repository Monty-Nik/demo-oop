<?php
namespace Controller;

use Model\Building;
use Model\Premise;
use Src\Auth\Auth;
use Src\Request;
use Src\View;

class BuildingController
{
    // Список зданий
    public function index(Request $request): string
    {
        $buildings = Building::with('premises')->get();
        return (new View())->render('building.index', [
            'buildings' => $buildings,
            'isAdmin' => Auth::user()->isAdmin()
        ]);
    }

    // Форма создания здания (только для сотрудников деканата)
    public function createForm(Request $request): string
    {
        return (new View())->render('building.create');
    }

    // Сохранение нового здания
    public function store(Request $request): void
    {
        Building::create($request->all());
        app()->route->redirect('/buildings');
    }

    // Просмотр конкретного здания с помещениями
    public function show(Request $request): string
    {
        $building = Building::with('premises')->find($request->id);
        $totalArea = $building->premises->sum('area');
        $totalSeats = $building->premises->sum('seats');

        return (new View())->render('building.show', [
            'building' => $building,
            'totalArea' => $totalArea,
            'totalSeats' => $totalSeats
        ]);
    }

    // Статистика по всем зданиям
    public function statistics(): string
    {
        $buildings = Building::with('premises')->get();
        $totalAllArea = $buildings->sum('total_area');
        $totalAllSeats = $buildings->sum('total_seats');

        return (new View())->render('building.statistics', [
            'buildings' => $buildings,
            'totalAllArea' => $totalAllArea,
            'totalAllSeats' => $totalAllSeats
        ]);
    }
}