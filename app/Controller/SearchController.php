<?php
namespace Controller;

use Model\Building;
use Model\Premise;
use Src\Request;
use Src\View;
use function Collect\collection;

class SearchController
{
    public function search(Request $request): string
    {
        $buildings = collection(Building::with('premises')->get()->toArray());

        // Фильтрация с помощью коллекции
        if ($request->get('name')) {
            $buildings = $buildings->filter(function($building) use ($request) {
                return stripos($building['name'], $request->get('name')) !== false;
            });
        }

        if ($request->get('address')) {
            $buildings = $buildings->filter(function($building) use ($request) {
                return stripos($building['address'], $request->get('address')) !== false;
            });
        }

        // Добавляем вычисляемые поля
        $buildings = $buildings->map(function($building) {
            $premises = collection($building['premises']);
            $building['total_area'] = $premises->sum('area');
            $building['total_seats'] = $premises->sum('seats');
            return $building;
        });

        return (new View())->render('search.results', [
            'buildings' => $buildings->toArray(),
            'query' => $request->all()
        ]);
    }

    public function searchPremises(Request $request): string
    {
        $buildings = Building::all();
        $types = Premise::getTypes();

        $premises = collection(Premise::with('building')->get()->toArray());

        // Фильтрация с помощью коллекции
        if ($request->get('name')) {
            $premises = $premises->filter(function($premise) use ($request) {
                return stripos($premise['name'], $request->get('name')) !== false;
            });
        }

        if ($request->get('type')) {
            $premises = $premises->filter(function($premise) use ($request) {
                return $premise['type'] === $request->get('type');
            });
        }

        if ($request->get('building_id')) {
            $premises = $premises->filter(function($premise) use ($request) {
                return $premise['building_id'] == $request->get('building_id');
            });
        }

        if ($request->get('min_area')) {
            $premises = $premises->filter(function($premise) use ($request) {
                return $premise['area'] >= $request->get('min_area');
            });
        }

        return (new View())->render('search.premises', [
            'premises' => $premises->toArray(),
            'buildings' => $buildings,
            'types' => $types,
            'query' => $request->all()
        ]);
    }
}