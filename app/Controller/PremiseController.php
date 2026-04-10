<?php
namespace Controller;

use Model\Building;
use Model\Premise;
use Src\Request;
use Src\View;

class PremiseController
{
    // Форма создания помещения
    public function createForm(Request $request): string
    {
        $buildings = Building::all();
        return (new View())->render('premise.create', [
            'buildings' => $buildings,
            'types' => Premise::getTypes()
        ]);
    }

    // Сохранение помещения
    public function store(Request $request): void
    {
        Premise::create($request->all());
        app()->route->redirect('/buildings/' . $request->building_id);
    }

    // Помещения по зданию (для select)
    public function getByBuilding(Request $request): string
    {
        $premises = Premise::where('building_id', $request->building_id)->get();
        return json_encode($premises);
    }
}