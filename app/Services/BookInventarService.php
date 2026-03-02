<?php

namespace App\Services;

use App\Models\BookInventar;
use Illuminate\Support\Facades\Cache;


class BookInventarService
{

//    public function getBookInventarByRfid($rfid_tag_id)
//    {
//        $cacheKey = "book_inventar_{$rfid_tag_id}";
//        if (Cache::has($cacheKey)) {
//            \Log::info("CACHE ishladi: $rfid_tag_id");
//            return Cache::get($cacheKey);
//        }
//
//        // Cache’da yo‘q bo‘lsa, DB’dan olib kelamiz (cache’ga yozilmaydi)
//        \Log::info("DB QUERY ishladi: $rfid_tag_id");
//
//        $bookInventar = BookInventar::with(['book', 'debtor'])
//            ->where('rfid_tag_id', $rfid_tag_id)
//            ->first();
//
//        return $bookInventar ? $bookInventar->toArray() : null;
//    }
    public function getBookInventarByRfid($rfid_tag_id)
    {
        $cacheKey = "book_inventar_{$rfid_tag_id}";

//        // Avval cache’dan tekshiramiz

        if (Cache::has($cacheKey)) {
            \Log::info("CACHE ishladi 35 qator BookInventarService: $rfid_tag_id");
            return Cache::get($cacheKey);
        }

//        // Agar cache’da bo‘lmasa, DB’dan olib kelib cache’ga yozamiz
        \Log::info("DB QUERY ishladi: $rfid_tag_id");

        $bookInventar = BookInventar::select(['id', 'rfid_tag_id', 'isActive'])->where('rfid_tag_id', $rfid_tag_id)
            ->first();
        if ($bookInventar) {
            $isActive = $bookInventar->isActive;
            if ($bookInventar->homeDebtors[0]->is_not_given_home) {
                $isActive = 1;
            }
            $data = [
                "id" => $bookInventar->id,
                "rfid_tag_id" => $bookInventar->rfid_tag_id,
                "isActive" => $isActive
            ];
            // Bu yerda muddatni belgilaysiz
            Cache::put($cacheKey, $data, now()->addDays(10));
            return $data;
        }

        return null;
    }

}
