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
 * Class Who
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
 * @property Book[] $books
 * @property User $user
 * @property User $user
 * @property WhoTranslation[] $whoTranslations
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Who extends Model implements TranslatableContract
{
    use CacheableModel;

    use Translatable; // 2. To add translation methods
    public $translatedAttributes = ['title', 'locale', 'slug', 'body'];



    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['code','isActive','image_path','icon_path','created_by','updated_by'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function books()
    {
        return $this->hasMany('App\Models\Book', 'who_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function whoTranslations()
    {
        return $this->hasMany('App\Models\WhoTranslation', 'who_id', 'id');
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
        $startDate = Carbon::createFromFormat('Y-m', $from)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $from)->endOfMonth();

        $result = DB::select(
            "SELECT COUNT(DISTINCT bil.book_id) AS total
         FROM whos AS bt
         LEFT JOIN books AS b ON b.who_id = bt.id
         LEFT JOIN book_inventars AS bil ON bil.book_id = b.id
         WHERE b.status = 1
           AND bil.isActive = 1
           AND bt.id = ?
           AND bil.created_at BETWEEN ? AND ?
        ",
            [$id, $startDate, $endDate]
        );

        return $result[0]->total ?? 0;
    }

    public static function GetCountBookCopiesByBookTypeByMonthAndId($id = null, $year, $month)
    {
        $from = $year . '-' . $month;

        $startDate = Carbon::createFromFormat('Y-m', $from)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $from)->endOfMonth();

        $result = DB::select(
            "SELECT COUNT(*) AS nusxa
         FROM whos AS bt
         LEFT JOIN books AS b ON b.who_id = bt.id
         LEFT JOIN book_inventars AS bil ON bil.book_id = b.id
         WHERE b.status = 1
           AND bil.isActive = 1
           AND bt.id = ?
           AND bil.created_at BETWEEN ? AND ?",
            [$id, $startDate, $endDate]
        );

        return $result[0]->nusxa ?? 0;
    }

    public function activeBooks()
    {
        return $this->hasMany(Book::class, 'who_id', 'id')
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
            'who_id',     // books.who_id (foreign key on through)
            'book_id',           // book_inventars.book_id (foreign key on related)
            'id',                // local key on books_types
            'id'                 // local key on books
        )->where('books.status', 1);           // va faqat status=1 bo'lgan kitoblar
    }

}
