<?php
namespace Controller;

use Model\Building;
use Model\Premise;
use Src\Request;
use Src\View;

class SearchController
{
    // Поиск зданий
    public function search(Request $request): string
    {
        $query = Building::query();

        // Поиск по названию
        if ($request->get('name')) {
            $query->where('name', 'like', '%' . $request->get('name') . '%');
        }

        // Поиск по адресу
        if ($request->get('address')) {
            $query->where('address', 'like', '%' . $request->get('address') . '%');
        }

        // Поиск по минимальной площади
        if ($request->get('min_area')) {
            $query->whereHas('premises', function($q) use ($request) {
                $q->havingRaw('SUM(area) >= ?', [$request->get('min_area')]);
            });
        }

        // Поиск по минимальному количеству мест
        if ($request->get('min_seats')) {
            $query->whereHas('premises', function($q) use ($request) {
                $q->havingRaw('SUM(seats) >= ?', [$request->get('min_seats')]);
            });
        }

        $buildings = $query->with('premises')->get();

        return (new View())->render('search.results', [
            'buildings' => $buildings,
            'query' => $request->all()
        ]);
    }

    // Поиск помещений
    public function searchPremises(Request $request): string
    {
        // Всегда передаем списки для фильтров, даже до поиска
        $buildings = Building::all();  // ← ВСЕГДА загружаем здания
        $types = Premise::getTypes();  // ← ВСЕГДА загружаем типы

        $query = Premise::query()->with('building');

        // Применяем фильтры только если есть параметры поиска
        if ($request->get('name')) {
            $query->where('name', 'like', '%' . $request->get('name') . '%');
        }

        if ($request->get('type')) {
            $query->where('type', $request->get('type'));
        }

        if ($request->get('building_id')) {
            $query->where('building_id', $request->get('building_id'));
        }

        if ($request->get('min_area')) {
            $query->where('area', '>=', $request->get('min_area'));
        }

        $premises = $query->get();

        return (new View())->render('search.premises', [
            'premises' => $premises,
            'buildings' => $buildings,
            'types' => $types,
            'query' => $request->all()
        ]);
    }
}