<?php

namespace App\Models;

use App\Traits\CacheableModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Astrotomic\Translatable\Translatable;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Class BookAccessType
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
 * @property BookAccessTypeTranslation[] $bookAccessTypeTranslations
 * @property User $user
 * @property User $userBy
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class BookAccessType extends Model implements TranslatableContract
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
     * @return \Illuminate\Database\Eloquent\Relations\hasMany
     */
    public function books()
    {
        return $this->hasMany('App\Models\Book', 'book_access_type_id', 'id');
    }
    /**
     * @return \Illuminate\Database\Eloquent\Relations\hasMany
     */
    public function journals()
    {
        return $this->hasMany('App\Models\Journal', 'book_access_type_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bookAccessTypeTranslations()
    {
        return $this->hasMany('App\Models\BookAccessTypeTranslation', 'book_access_type_id', 'id');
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

        $data['code'] = $request->input('code');
        $data['isActive'] = $request->input('isActive');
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

    public function activeBooks()
    {
        return $this->hasMany(Book::class, 'book_access_type_id', 'id')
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
            'book_access_type_id',     // books.book_access_type_id (foreign key on through)
            'book_id',           // book_inventars.book_id (foreign key on related)
            'id',                // local key on books_types
            'id'                 // local key on books
        )->where('books.status', 1);           // va faqat status=1 bo'lgan kitoblar
    }

}
