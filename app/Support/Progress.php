<?php

namespace App\Support;

class Progress
{
    public static function percent(int $done, int $total): int
    {
        return $total === 0 ? 0 : (int) round($done / $total * 100);
    }
}
