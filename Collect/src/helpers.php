<?php

namespace Collect;

if (!function_exists('Collect\collection')) {

    function collection(array $array = []): Collect
    {
        return new Collect($array);
    }
}

if (!function_exists('collect')) {

    function collect(array $array = []): Collect
    {
        return new Collect($array);
    }
    if (!function_exists('PremiseCalculator\calculatePremises')) {
        function calculatePremises(array $premises = []): PremiseCalculator
        {
            return new PremiseCalculator($premises);
        }
    }
}