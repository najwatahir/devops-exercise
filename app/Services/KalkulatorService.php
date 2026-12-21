<?php

namespace App\Services;

class KalkulatorService
{
    public function tambah(float $a, float $b): float
    {
        return $a + $b;
    }

    public function bagi(float $a, float $b): ?float
    {
        if ($b == 0.0) {
            return null;
        }

        return $a / $b;
    }

    public function kurang(float $a, float $b): float
    {
        return $a - $b;
    }

    public function kali(float $a, float $b): float
    {
        return $a * $b;
    }
}
