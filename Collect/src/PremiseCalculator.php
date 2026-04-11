<?php

namespace PremiseCalculator;

use function Collect\collection;

class PremiseCalculator
{
    private array $premises;

    public function __construct(array $premises = [])
    {
        $this->premises = $premises;
    }

    /**
     * Общая площадь всех помещений
     */
    public function totalArea(): float
    {
        return collection($this->premises)->sum('area');
    }

    /**
     * Общее количество посадочных мест
     */
    public function totalSeats(): int
    {
        return collection($this->premises)->sum('seats');
    }

    /**
     * Средняя площадь помещения
     */
    public function averageArea(): float
    {
        return collection($this->premises)->avg('area');
    }

    /**
     * Количество помещений по типам
     */
    public function countByType(): array
    {
        return collection($this->premises)
            ->groupBy('type')
            ->map(function($group) {
                return collection($group)->count();
            })
            ->toArray();
    }

    /**
     * Статистика по зданию
     */
    public function buildingStatistics(): array
    {
        $premisesByBuilding = collection($this->premises)->groupBy('building_id');

        return $premisesByBuilding->map(function($premises, $buildingId) {
            $premisesCollection = collection($premises);
            return [
                'building_id' => $buildingId,
                'total_area' => $premisesCollection->sum('area'),
                'total_seats' => $premisesCollection->sum('seats'),
                'premises_count' => $premisesCollection->count()
            ];
        })->toArray();
    }

    /**
     * Найти помещение с максимальной площадью
     */
    public function largestPremise(): ?array
    {
        if (empty($this->premises)) {
            return null;
        }

        $maxArea = collection($this->premises)->max('area');
        return collection($this->premises)->filter(function($premise) use ($maxArea) {
            return $premise['area'] == $maxArea;
        })->first();
    }

    /**
     * Найти помещение с минимальной площадью
     */
    public function smallestPremise(): ?array
    {
        if (empty($this->premises)) {
            return null;
        }

        $minArea = collection($this->premises)->min('area');
        return collection($this->premises)->filter(function($premise) use ($minArea) {
            return $premise['area'] == $minArea;
        })->first();
    }
}