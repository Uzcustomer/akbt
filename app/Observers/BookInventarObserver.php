<?php

namespace App\Observers;

use App\Models\BookInventar;
use Illuminate\Support\Facades\Cache;

class BookInventarObserver
{

    public function saved(BookInventar $inventar)
    {
        if (!$inventar->rfid_tag_id) {
            return;
        }

        $cacheKey = "book_inventar_{$inventar->rfid_tag_id}";

        Cache::forget($cacheKey);

        // RELATIONLARNI TO‘G‘RI YUKLASH
        $freshInventar = BookInventar::with([
            'book',
            'activeDebtors.reader'
        ])->find($inventar->id);

        Cache::put($cacheKey, $freshInventar, now()->addDays(10));
    }

    public function deleted(BookInventar $inventar)
    {
        if ($inventar->rfid_tag_id) {
            Cache::forget("book_inventar_{$inventar->rfid_tag_id}");
        }
    }

}
