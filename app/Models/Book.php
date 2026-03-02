<?php

namespace App\Models;

use App\Traits\CacheableModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Class Book
 *
 * @property $id
 * @property $dc_title
 * @property $authors_mark
 * @property $slug
 * @property $dc_subjects
 * @property $dc_creators
 * @property $dc_authors
 * @property $dc_UDK
 * @property $uk
 * @property $dc_BBK
 * @property $dc_source
 * @property $dc_rights
 * @property $dc_relation
 * @property $dc_publisher
 * @property $dc_identifier
 * @property $dc_published_city
 * @property $ISBN
 * @property $dc_description
 * @property $dc_date
 * @property $dc_coverage
 * @property $dc_contributor
 * @property $image_path
 * @property $full_text_path
 * @property $file_format
 * @property $file_format_type
 * @property $file_size
 * @property $betlar_soni
 * @property $price
 * @property $status
 * @property $location_index
 * @property $published_year
 * @property $extra1
 * @property $extra2
 * @property $extra3
 * @property $extra4
 * @property $books_type_id
 * @property $book_language_id
 * @property $book_text_id
 * @property $book_text_type_id
 * @property $book_access_type_id
 * @property $book_file_type_id
 * @property $created_by
 * @property $updated_by
 * @property $created_at
 * @property $updated_at
 *
 * @property BooksType $booksType
 * @property BookAccessType $bookAccessType
 * @property BookFileType $bookFileType
 * @property BookLanguage $bookLanguage
 * @property BookText $bookText
 * @property BookTextType $bookTextType
 * @property User $user
 * @property User $userBy
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Book extends Model
{
    use CacheableModel;

    use Sluggable;
    static $rules = [
        'dc_title' => 'required',
        'betlar_soni' => 'required',
        'price' => 'required',
        'status' => 'required',
        'slug' => 'required',
    ];


    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['dc_title', 'authors_mark', 'slug', 'dc_subjects', 'dc_creators', 'dc_authors', 'dc_UDK', 'dc_BBK', 'dc_source', 'dc_rights', 'dc_relation', 'dc_publisher', 'dc_identifier', 'dc_published_city', 'ISBN', 'dc_description', 'dc_date', 'dc_coverage', 'dc_contributor', 'image_path', 'full_text_path', 'file_format', 'file_format_type', 'file_size', 'betlar_soni', 'price', 'status', 'published_year', 'extra1', 'extra2', 'extra3', 'extra4', 'books_type_id', 'book_language_id', 'book_text_id', 'book_text_type_id', 'book_access_type_id', 'book_file_type_id', 'created_by', 'updated_by', 'where_id', 'who_id', 'subject_id', 'uk', 'location_index', 'circulation', 'printing_plate', 'parallel_title', 'translation_title'];
    /**
     * Return the sluggable configuration array for this model.
     *
     * @return array
     */
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'dc_title'
            ]
        ];
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function booksType()
    {
        return $this->hasOne('App\Models\BooksType', 'id', 'books_type_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function bookAccessType()
    {
        return $this->hasOne('App\Models\BookAccessType', 'id', 'book_access_type_id');
    }
    // public function bookAccessType()
    // {
    //  return $this->belongsTo(BookAccessType::class);
    // }
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function bookFileType()
    {
        return $this->hasOne('App\Models\BookFileType', 'id', 'book_file_type_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function subject()
    {
        return $this->hasOne('App\Models\Subject', 'id', 'subject_id');
    }
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function whos()
    {
        return $this->hasOne('App\Models\Who', 'id', 'who_id');
    }
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function wheres()
    {
        return $this->hasOne('App\Models\Where', 'id', 'where_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bookInventar()
    {
        return $this->hasMany('App\Models\BookInventar', 'book_id', 'id');
    }
    public function bookInformation()
    {
        return $this->hasMany('App\Models\BookInformation', 'book_id', 'id');
    }
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function bookLanguage()
    {
        return $this->hasOne('App\Models\BookLanguage', 'id', 'book_language_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function bookText()
    {
        return $this->hasOne('App\Models\BookText', 'id', 'book_text_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function bookTextType()
    {
        return $this->hasOne('App\Models\BookTextType', 'id', 'book_text_type_id');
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

     /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function extraAuthorBooks()
    {
        return $this->hasMany('App\Models\ExtraAuthorBook', 'book_id', 'id');
    }


    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeTotalAll()
    {
        $totalBooks = Cache::remember('total_books_count', now()->addDay(), function () {
            return (int) DB::table('book_inventars')
                ->where('isActive', 1)
                ->distinct('book_id')
                ->count('book_id');
        });

        return $totalBooks;
    }

    public static function scopeTotalAllPdf()
    {
        $model = self::where('full_text_path', '<>', "");
        return $model->count();
    }
    public static function scopeTotalAllDcSourcePdf()
    {
        $model = self::where('dc_source', '<>', "");

        return $model->count();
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

            $roles = Auth::user()->getRoleNames()->toArray();
            if (count($roles) > 0) {
                $user = Auth::user()->profile;
                if($user != null){
                    $model->organization_id = $user->organization_id;
                    $model->branch_id  = $user->branch_id;
                    $model->deportment_id  = $user->department_id;
                }
            }
        });
        static::updating(function ($model) {
            $model->updated_by = Auth::id();
        });
    }

    public static function getBookStatistics($year, $month)
    {
        $startDate = Carbon::createFromFormat('Y-m', "$year-$month")->startOfMonth()->toDateString();
        $endDate   = Carbon::createFromFormat('Y-m', "$year-$month")->endOfMonth()->toDateString();

        $cacheKey = "book_stats_{$year}_{$month}";

        return Cache::remember($cacheKey, 10080, function () use ($startDate, $endDate) {
            // Nomda: distinct kitoblar soni
            $nomda = Book::where('status', 1)
                ->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])
                ->distinct('id')
                ->count('id');

            // Nusxa: active inventarlar soni
            $nusxa = BookInventar::whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])
                ->distinct('id')
                ->count('id');

            return [
                'nomda' => $nomda,
                'nusxa' => $nusxa
            ];
        });
    }

    public function inventars()
    {
        return $this->hasMany(BookInventar::class, 'book_id', 'id');
    }

    //        return $this->hasMany(BookInventar::class, 'book_id');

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
        $data['circulation'] = $request->input('circulation');
        $data['printing_plate'] = $request->input('printing_plate');
        return $data;
    }
    public static function rules()
    {

        foreach (config('app.locales') as $k => $locale) {
            $rules['title_' . $k] = 'required';
        }
        return $rules;
    }

    public static function GetBibliographicById($id)
    {
        $book = self::with(['bookFileType', 'booksType', 'bookLanguage'])->find($id);

        if (!$book) {
            return null;
        }

        $out = [];

        /** 1️⃣ Shifr (location + author mark) */
        $out[] = trim($book->location_index . ' ' . $book->authors_mark);

        /** 2️⃣ Mualliflar */
        $authorsArray = [];
        if ($book->dc_authors) {
            $authorsArray = json_decode($book->dc_authors, true) ?? [];
        }

        $authorsCount = count($authorsArray);

        // Mualliflar satri (yuqorida)
        if ($authorsCount > 0) {
            if ($authorsCount <= 2) {
                $out[] = '<b>' . implode(', ', $authorsArray) . '</b><br>';
            } else {
                $out[] = '<b>' . $authorsArray[0] . '</b><br>';
            }
        }

        /** 3️⃣ Kitob nomi */
        if ($book->dc_title) {
            if ($book->parallel_title != null){
                $out[] = $book->dc_title.'='.$book->parallel_title;
            }else{
                $out[] = $book->dc_title;
            }
        }

        /** 4️⃣ Fayl turi */
        if ($book->bookFileType) {
            $out[] = '[' . $book->bookFileType->title . ']';
        }

        /** 5️⃣ Slashdan keyingi mualliflar */
        if ($authorsCount > 0) {
            if ($authorsCount <= 2) {
                $out[] = '/ ' . implode(', ', $authorsArray);
            } else {
                $out[] = '/ ' . $authorsArray[0] . ' [va boshq.]';
            }
        }

        /** 6️⃣ Nashr joyi */
        if ($book->dc_published_city) {
            $out[] = '– ' . $book->dc_published_city;
        }

        /** 7️⃣ Nashriyot + yil */
        if ($book->dc_publisher) {
            $year = $book->published_year ? ', ' . $book->published_year : '';
            $out[] = ': ' . $book->dc_publisher . $year;
        }

        /** 8️⃣ Betlar soni */
        if ($book->betlar_soni) {
            $out[] = '. – ' . $book->betlar_soni . ' b.';
        }

        /** 9️⃣ Kitob turi */
        if ($book->booksType) {
            $out[] = '<br><b>' . $book->booksType->title . '</b>.';
        }

        /** 🔟 Til */
        if ($book->bookLanguage) {
            $out[] = '<b>' . $book->bookLanguage->title . '</b>.';
        }

        return implode(' ', $out);
    }


//    public static function GetBibliographicById($id)
//    {
//        $book = self::with(['bookFileType', 'booksType', 'bookLanguage'])->find($id);
//
//        if (!$book) {
//            return null;
//        }
//
//        $bibliographicdata = [];
//
//        // 1) Location va author mark
//        $bibliographicdata[] = $book->location_index . '&nbsp; ' . $book->authors_mark . '&nbsp;';
//
//        // 2) Avtorlar (bold)
//        if ($book->dc_authors) {
//            $authors = implode(' ', json_decode($book->dc_authors));
//            $bibliographicdata[] = "<b>$authors</b><br>";
//        }
//
//        // 3) Kitob nomi
//        if ($book->dc_title) {
//            $bibliographicdata[] = $book->dc_title;
//        }
//
//        // 4) Fayl turi
//        if ($book->book_file_type_id && $book->bookFileType) {
//            $bibliographicdata[] = '[' . $book->bookFileType->title . ']:';
//        }
//
//        // 5) Yana avtorlar (slash bilan)
//        if ($book->dc_authors) {
//            $authors = implode(' ', json_decode($book->dc_authors));
//            $bibliographicdata[] = "/ $authors.";
//        }
//
//        // 6) Noshir shahri
//        if ($book->dc_published_city) {
//            $bibliographicdata[] = '<span class="dashes">-</span>' . $book->dc_published_city . '.:';
//        }
//
//        // 7) Noshir nomi + yil
//        if ($book->dc_publisher) {
//            $year = $book->published_year ?? '';
//            $bibliographicdata[] = ' ' . $book->dc_publisher . ($year ? ', ' . $year : '');
//        }
//
//        // 8) Betlar soni
//        if ($book->betlar_soni) {
//            $bibliographicdata[] = '. <span class="dashes">-</span>' . $book->betlar_soni . ' b.';
//        }
//
//        // 9) Kitob turi
//        if ($book->books_type_id && $book->booksType) {
//            $bibliographicdata[] = '.<br><b>' . $book->booksType->title . '</b>.';
//        }
//
//        // 10) Til
//        if ($book->book_language_id && $book->bookLanguage) {
//            $bibliographicdata[] = '<b>' . $book->bookLanguage->title . '</b>.';
//        }
//
//        return implode(' ', $bibliographicdata);
//    }
//
    public static function GetCountBookByUserByMonth($user_id = null, $year, $month)
    {
        $locale = app()->getLocale();
        $cacheKey = "book_count_user_{$user_id}_{$year}_{$month}_{$locale}";

        return Cache::remember($cacheKey, 86400, function () use ($user_id, $year, $month) {
            $startDate = Carbon::createFromFormat('Y-m', "$year-$month")->startOfMonth();
            $endDate = Carbon::createFromFormat('Y-m', "$year-$month")->endOfMonth();

            $query = DB::table('books')
                ->where('status', 1)
                ->whereBetween('created_at', [$startDate, $endDate]);

            if ($user_id) {
                $query->where('created_by', $user_id);
            }

            return $query->count();
        });
//        $startDate = Carbon::createFromFormat('Y-m', "$year-$month")->startOfMonth();
//        $endDate = Carbon::createFromFormat('Y-m', "$year-$month")->endOfMonth();
//
//        $query = DB::table('books')
//            ->where('status', 1)
//            ->whereBetween('created_at', [$startDate, $endDate]);
//
//        if ($user_id) {
//            $query->where('created_by', $user_id);
//        }
//
//        return $query->distinct('id')->count('id');
    }

    public function type()
    {
        return $this->belongsTo(BooksType::class, 'books_type_id', 'id');
    }

    public static function GetBookTopTemplateById($id)
    {
        $book = self::with(['booksType', 'booksType.translations'])->find($id);
        if($book != null){
            $all_authors = '';
            if ($book->dc_authors) {
                foreach (json_decode($book->dc_authors) as $key => $value) {
                    $all_authors .= $value . ' ';
                }
            }
            $image='<img src="/book_no_photo.jpg" alt="image-description img-fluid d-block mx-auto attachment-shop_catalog size-shop_catalog wp-post-image img-fluid" width="120">';
            if ($book->image_path){
                $image='<img src="/storage/'.$book->image_path.'" alt="image-description img-fluid d-block mx-auto attachment-shop_catalog size-shop_catalog wp-post-image img-fluid" width="120">';
            }
            $link=url(app()->getLocale() . '/books/' . $book->id);

            return '<div class="product product__card border-right">
            <div class="media p-3 p-md-4d875">
                <a href="'.$link.'" class="d-block">
                    '.$image.'
                </a>
                <div class="media-body ml-4d875">
                    <div class="text-uppercase font-size-1 mb-1 text-truncate"><a href="'.$link.'">'.$book->booksType->title.'</a></div>
                    <h2 class="woocommerce-loop-product__title h6 text-lh-md mb-1 text-height-2 crop-text-2 h-dark"><a href="'.$link.'">'.$book->dc_title.'</a></h2>
                    <div class="font-size-2 mb-1 text-truncate"><a href="'.$link.'" class="text-gray-700">'.$all_authors.'</a></div>
                    <div class="price d-flex align-items-center font-weight-medium font-size-3">
                        <span class="woocommerce-Price-amount amount"><span class="woocommerce-Price-currencySymbol"></span></span>
                    </div>
                </div>
            </div>
        </div>';
        }
    }

    public static function GetCountBookByUserByTwoMonth($user_id = null, $startDate, $endDate)
    {
        // Sanalarni to'g'ri formatga o'tkazish
        $start = Carbon::parse($startDate)->toDateString();
        $end = Carbon::parse($endDate)->toDateString();

        if ($user_id) {
            $cards = DB::select("
            SELECT COUNT(DISTINCT b.id) AS nomda
            FROM books AS b
            WHERE b.status = 1
              AND b.created_by = ?
              AND DATE(b.created_at) BETWEEN ? AND ?
        ", [$user_id, $start, $end]);
        } else {
            $cards = DB::select("
            SELECT COUNT(DISTINCT b.id) AS nomda
            FROM books AS b
            WHERE b.status = 1
              AND DATE(b.created_at) BETWEEN ? AND ?
        ", [$start, $end]);
        }

        return $cards[0]->nomda ?? 0;
    }



}
