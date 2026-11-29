<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class DatabaseHealthProbe
{
    public function check(): float
    {
        $startedAt = hrtime(true);
        DB::select('select 1');

        return round((hrtime(true) - $startedAt) / 1_000_000, 2);
    }
}
