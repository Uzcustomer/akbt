<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class InventoryDetail
 *
 * @property $id
 * @property $isActive
 * @property $inventory_session_id
 * @property $book_inventar_id
 * @property $branch_id
 * @property $department_id
 * @property $is_correct_place
 * @property $created_at
 * @property $updated_at
 *
 * @property BookInventar $bookInventar
 * @property Branch $branch
 * @property Department $department
 * @property InventorySession $inventorySession
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class InventoryDetail extends Model
{

    static $rules = [
		'inventory_session_id' => 'required',
		'is_correct_place' => 'required',
    ];
    public static $DELETED = 0;
    public static $ACTIVE = 1;
    public static $SCANNER_SCANNED = 2;
    public static $NOT_SCANNED = 3;


    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['isActive','inventory_session_id','book_inventar_id','branch_id','department_id','is_correct_place'];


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
    public function inventorySession()
    {
        return $this->hasOne('App\Models\InventorySession', 'id', 'inventory_session_id');
    }



}
