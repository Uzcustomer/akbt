<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Class Debtor
 *
 * @property $id
 * @property $status
 * @property $taken_time
 * @property $return_time
 * @property $returned_time
 * @property $count_prolong
 * @property $how_many_days
 * @property $reader_id
 * @property $book_id
 * @property $book_information_id
 * @property $book_inventar_id
 * @property $branch_id
 * @property $department_id
 * @property $created_by
 * @property $updated_by
 * @property $created_at
 * @property $updated_at
 *
 * @property Book $book
 * @property BookInformation $bookInformation
 * @property BookInventar $bookInventar
 * @property Branch $branch
 * @property Department $department
 * @property User $user
 * @property User $userTo
 * @property User $userBy
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Debtor extends Model
{
    public static $DELETED = 0;
    public static $GIVEN = 1;
    public static $TAKEN = 2;

    static $rules = [
		'status' => 'required',
		'taken_time' => 'required',
		'count_prolong' => 'required',
		'how_many_days' => 'required',
    ];


    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['status','taken_time','return_time','returned_time','count_prolong','how_many_days','reader_id','book_id','book_information_id','book_inventar_id','branch_id','department_id','created_by','updated_by', 'is_not_given_home'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function book()
    {
        return $this->hasOne('App\Models\Book', 'id', 'book_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function bookInformation()
    {
        return $this->hasOne('App\Models\BookInformation', 'id', 'book_information_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function bookInventar()
    {
        return $this->hasOne('App\Models\BookInventar', 'id', 'book_inventar_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function branch()
    {
        return $this->hasOne('App\Models\Branch', 'id', 'branch_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function department()
    {
        return $this->hasOne('App\Models\Department', 'id', 'department_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function reader()
    {
        return $this->hasOne('App\Models\User', 'id', 'reader_id');
    }


// Debtor model
    public function foydalanuvchi()
    {
        return $this->belongsTo(\App\Models\User::class, 'reader_id', 'id');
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
    public static function GetStatus($status)
    {
        if($status==self::$GIVEN){
            return "<span class='btn btn-sm btn-primary'>".__("GIVEN")."</span>";
        }elseif($status==self::$TAKEN){
            return "<span class='btn btn-sm btn-success'>".__("TAKEN")."</span>";
        }elseif($status==self::$DELETED){
            return __("DELETED");
        }
        return __("UNKNOWN");
    }

    public static function GetStatusCount($reader_id, $from, $to, $status)
    {
        $statdebtor_by_reader = Debtor::with(['reader', 'reader.profile'])->where('reader_id', '=', $reader_id)->where('status', '=', $status)->whereBetween(DB::raw('DATE(taken_time)'), [$from, $to])->get();

        return $statdebtor_by_reader->count();
    }
    public static function GetStatusCountById($reader_id, $status)
    {
        return Debtor::where('reader_id', $reader_id)
            ->where('status', $status)
            ->count();
    }


    public static function GetCountBookByBookTypeByMonthAndIdAndStatus($id = null, $year, $month, $status)
    {
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate   = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        return DB::table('debtors as d')
            ->join('books as b', 'b.id', '=', 'd.book_id')
            ->join('books_types as bt', 'bt.id', '=', 'b.books_type_id') // ✅ or books_type_id if that’s your schema
            ->where('b.status', 1)
            ->where('bt.isActive', 1)
            ->where('d.status', $status)
            ->where('bt.id', $id)
            ->whereBetween('d.taken_time', [$startDate, $endDate])
            ->distinct('d.book_id')
            ->count('d.book_id');
    }


    public static function GetCountBookByUserByTwoMonth($user_id = null, $startDate, $endDate, $status)
    {
        if (!$user_id) {
            return 0;
        }

        $query = DB::table('debtors as d')
            ->where('d.created_by', $user_id);

        if ($status == self::$GIVEN) {
            $query->whereBetween('d.taken_time', [$startDate, $endDate]);
        } else {
            $query->whereBetween(DB::raw('DATE(d.updated_at)'), [$startDate, $endDate]);
        }

        return $query->distinct('d.book_id')->count('d.book_id');
    }


}
