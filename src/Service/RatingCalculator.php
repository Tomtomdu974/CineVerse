<?php

namespace App\Service;

class RatingCalculator
{
    public function average(array $ratings): float
    {
        if (count($ratings) === 0) {
            throw new \InvalidArgumentException('Le tableau de notes ne peut pas être vide');
        }

        return array_sum($ratings) / count($ratings);
    }
}
