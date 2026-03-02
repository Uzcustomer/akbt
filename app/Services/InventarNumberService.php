<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class InventarNumberService
{
    public static function generate(): string
    {
        return DB::transaction(function () {

            $last = User::lockForUpdate()
                ->orderByRaw("CAST(SUBSTRING(inventar_number, 2) AS UNSIGNED) DESC")
                ->value('inventar_number');

            if ($last) {
                $number = (int) substr($last, 1) + 1;
            } else {
                $number = 1;
            }

            return 'f' . $number;
        });
    }
}
