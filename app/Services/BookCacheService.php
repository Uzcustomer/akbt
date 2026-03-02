<?php

namespace App\Services;

use App\Models\BookInventar;
use Illuminate\Support\Facades\Cache;

class BookCacheService
{
    protected $ttl; // cache saqlash muddati (kunlarda)
    public function __construct($days = 10)
    {
        $this->ttl = now()->addDays($days);
    }

    /**
     * Cache kalit generatsiya qilish
     */
    private function makeKey($rfidTagId)
    {
        return "book_inventar_{$rfidTagId}";
    }

    /**
     * Cache’dan olish (bor bo‘lsa)
     */
    public function getInventar($rfidTagId)
    {
        $key = $this->makeKey($rfidTagId);
        return Cache::get($key);
    }

    /**
     * DB’dan olib, cachega yozish
     */
    public function rememberInventar($rfidTagId)
    {
        $key = $this->makeKey($rfidTagId);

        return Cache::remember($key, $this->ttl, function () use ($rfidTagId) {
            return BookInventar::with(['book', 'activeDebtors'])
                ->where('rfid_tag_id', $rfidTagId)
                ->first();
        });
    }

    /**
     * Cache yangilash
     */
    public function putInventar(BookInventar $inventar)
    {
        $key = $this->makeKey($inventar->rfid_tag_id);

        // modelni relatsiyasi bilan qayta yuklash
        $freshData = BookInventar::with(['book', 'activeDebtors'])
            ->find($inventar->id);

        Cache::put($key, $freshData, $this->ttl);
    }

    /**
     * Cache o‘chirish
     */
    public function forgetInventar($rfidTagId)
    {
        Cache::forget($this->makeKey($rfidTagId));
    }
}
