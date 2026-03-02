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
 * Class BookLanguage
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
 * @property BookLanguageTranslation[] $bookLanguageTranslations
 * @property User $user
 * @property User $userBy
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class BookLanguage extends Model implements TranslatableContract
{
    use CacheableModel;

    use Translatable; // 2. To add translation methods
    public $translatedAttributes = ['title', 'locale', 'slug'];

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['code', 'isActive', 'image_path', 'icon_path', 'created_by', 'updated_by'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bookLanguageTranslations()
    {
        return $this->hasMany('App\Models\BookLanguageTranslation', 'book_language_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\hasMany
     */
    public function books()
    {
        return $this->hasMany('App\Models\Book', 'book_language_id', 'id');
    }

    public static function GetCountBookCopiesByBookTypeId($id = null)
    {
        if (!$id) return 0;

        $cacheKey = "books_copies_count_language_{$id}";

        return Cache::remember($cacheKey, 86400, function () use ($id) {
            return DB::table('books as b')
                ->leftJoin('book_inventars as bil', 'bil.book_id', '=', 'b.id')
                ->where('b.status', 1)
                ->where('bil.isActive', 1)
                ->where('b.book_language_id', $id)
                ->count('bil.id'); // count all copies
        });
    }

    public static function GetCountBookByBookTypeId($id = null)
    {
        if (!$id) return 0;

        $cacheKey = "books_distinct_count_language_{$id}";

        return Cache::remember($cacheKey, 86400, function () use ($id) {
            return DB::table('books as b')
                ->leftJoin('book_inventars as bil', 'bil.book_id', '=', 'b.id')
                ->where('b.status', 1)
                ->where('bil.isActive', 1)
                ->where('b.book_language_id', $id)
                ->distinct('bil.book_id')
                ->count('bil.book_id'); // count of distinct active books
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
        $data['code'] = $request->input('code');
        return $data;
    }
    public static function rules()
    {
        $rules['code'] = 'required';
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

        $cards = DB::select("SELECT SUM(COUNT(DISTINCT bil.book_id)) OVER() as nomda FROM `book_languages` as bt left JOIN books as b on b.book_language_id =bt.id left join book_inventars as bil on bil.book_id=b.id where b.status=1 and bil.isActive=1 and bt.id=$id and DATE(bil.created_at) between '$startDate' and '$endDate' GROUP by bil.book_id  limit 1;");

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

        $cards = DB::select("SELECT COUNT(*) as nusxa FROM `book_languages` as bt left JOIN books as b on b.book_language_id =bt.id left join book_inventars as bil on bil.book_id=b.id where b.status=1 and bil.isActive=1 and bt.id=$id and DATE(bil.created_at) between '$startDate' and '$endDate' GROUP by bt.id;");

        if (count($cards) > 0) {
            return $cards[0]->nusxa;
        }
        return 0;
    }


    public function activeBooks()
    {
        return $this->hasMany(Book::class, 'book_language_id', 'id')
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
            'book_language_id',     // books.books_type_id (foreign key on through)
            'book_id',           // book_inventars.book_id (foreign key on related)
            'id',                // local key on books_types
            'id'                 // local key on books
        )->where('books.status', 1);           // va faqat status=1 bo'lgan kitoblar
    }

}
