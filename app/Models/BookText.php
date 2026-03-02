<?php

namespace App\Models;

use App\Traits\CacheableModel;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Astrotomic\Translatable\Translatable;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Class BookText
 *
 * @property $id
 * @property $code
 * @property $isActive
 * @property $image_path
 * @property $icon_path
 * @property $created_by
 * @property $updated_by
 * @property $created_at
 * @property $updated_at
 *
 * @property BookTextTranslation[] $bookTextTranslations
 * @property User $user
 * @property User $userBy
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class BookText extends Model implements TranslatableContract
{
    use CacheableModel;

    use Translatable; // 2. To add translation methods
    public $translatedAttributes = ['title', 'locale', 'slug'];

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['code','isActive','image_path','icon_path','created_by','updated_by'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bookTextTranslations()
    {
        return $this->hasMany('App\Models\BookTextTranslation', 'book_text_id', 'id');
    }

     /**
     * @return \Illuminate\Database\Eloquent\Relations\hasMany
     */
    public function books()
    {
        return $this->hasMany('App\Models\Book', 'book_text_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\hasMany
     */
    public function journals()
    {
        return $this->hasMany('App\Models\Journal', 'book_text_id', 'id');
    }

    public static function GetCountBookCopiesByBookTypeId($id = null)
    {
        $cacheKey = 'book_copies_' . $id;

        return Cache::remember($cacheKey,  now()->addSeconds(86400), function () use ($id) {
            $cards = DB::select("
            SELECT COUNT(*) as nusxa
            FROM `book_texts` as bt
            LEFT JOIN books as b on b.book_text_id = bt.id
            LEFT JOIN book_inventars as bil on bil.book_id = b.id
            WHERE b.status = 1 AND bil.isActive = 1 AND bt.id = ?
            GROUP BY bt.id
        ", [$id]);

            if (count($cards) > 0) {
                return $cards[0]->nusxa;
            }

            return 0;
        });
    }

    public static function GetCountBookByBookTypeId($id = null)
    {
        $cacheKey = 'card_count_' . $id;

        // Cache 1 kun (1440 daqiqa) saqlansin
        return Cache::remember($cacheKey,  now()->addSeconds(86400), function () use ($id) {
            $cards = DB::select("
            SELECT SUM(COUNT(DISTINCT bil.book_id)) OVER() as nomda
            FROM `book_texts` as bt
            LEFT JOIN books as b on b.book_text_id = bt.id
            LEFT JOIN book_inventars as bil on bil.book_id = b.id
            WHERE b.status = 1 AND bil.isActive = 1 AND bt.id = ?
            GROUP BY bil.book_id
            LIMIT 1
        ", [$id]);

            if (count($cards) > 0) {
                return $cards[0]->nomda;
            }

            return 0;
        });
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function updatedBy()
    {
        return $this->hasOne('App\Models\User', 'id', 'updated_by');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function createdBy()
    {
        return $this->hasOne('App\Models\User', 'id', 'created_by');
    }

    public function scopeActive($query)
    {
        return $query->where('isActive', 1);
    }
    /**
     * This is model Observer which helps to do the same actions automatically when you creating or updating models
     *
     * @var array
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->created_by = Auth::id();
            $model->updated_by = Auth::id();
        });
        static::updating(function ($model) {
            $model->updated_by = Auth::id();
        });
    }

    public static function GetData(Request $request)
    {
        $data = [];
        foreach (config('app.locales') as $k => $locale) {
            $type = new self();
            foreach ($type->translatedAttributes as $key => $val) {
                $data[$k][$val] = $request->input($val . '_' . $k);
            }
        }

        $data['isActive'] = $request->input('isActive');
        return $data;
    }
    public static function rules()
    {
        foreach (config('app.locales') as $k => $locale) {
            $rules['title_' . $k] = 'required';
        }
        return $rules;
    }

    public static function GetCountBookByBookTypeByMonthAndId($id = null, $year, $month)
    {
        $from = $year . '-' . $month;
        $to = $year . '-' . $month;

        $startDate = Carbon::createFromFormat('Y-m', $from)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $to)->endOfMonth();

        $cards = DB::select("SELECT SUM(COUNT(DISTINCT bil.book_id)) OVER() as nomda FROM `book_texts` as bt left JOIN books as b on b.book_text_id =bt.id left join book_inventars as bil on bil.book_id=b.id where b.status=1 and bil.isActive=1 and bt.id=$id and DATE(bil.created_at) between '$startDate' and '$endDate' GROUP by bil.book_id  limit 1;");

        if (count($cards) > 0) {
            return $cards[0]->nomda;
        }
        return 0;
    }

    public static function GetCountBookCopiesByBookTypeByMonthAndId($id = null, $year, $month)
    {
        $from = $year . '-' . $month;
        $to = $year . '-' . $month;

        $startDate = Carbon::createFromFormat('Y-m', $from)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $to)->endOfMonth();

        $cards = DB::select("SELECT COUNT(*) as nusxa FROM `book_texts` as bt left JOIN books as b on b.book_text_id  =bt.id left join book_inventars as bil on bil.book_id=b.id where b.status=1 and bil.isActive=1 and bt.id=$id and DATE(bil.created_at) between '$startDate' and '$endDate' GROUP by bt.id;");

        if (count($cards) > 0) {
            return $cards[0]->nusxa;
        }
        return 0;
    }



    public function activeBooks()
    {
        return $this->hasMany(Book::class, 'book_text_id', 'id')
            ->where('status', 1)
            ->whereHas('bookInformation', function ($q) {
                $q->where('isActive', 1);
            });
    }

    public function activeBookCopies()
    {
        // Arguments: Related, Through, firstKey(on through), secondKey(on related)
        return $this->hasManyThrough(
            BookInventar::class, // related
            Book::class,         // through
            'book_text_id',     // books.book_text_id (foreign key on through)
            'book_id',           // book_inventars.book_id (foreign key on related)
            'id',                // local key on books_types
            'id'                 // local key on books
        )->where('books.status', 1);           // va faqat status=1 bo'lgan kitoblar
    }


}
