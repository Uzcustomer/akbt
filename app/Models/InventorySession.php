<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class InventorySession
 *
 * @property $id
 * @property $isActive
 * @property $code
 * @property $department_id
 * @property $started_at
 * @property $ended_at
 * @property $status
 * @property $created_by
 * @property $updated_by
 * @property $created_at
 * @property $updated_at
 *
 * @property Department $department
 * @property InventoryDetail[] $inventoryDetails
 * @property User $user
 * @property User $userBy
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class InventorySession extends Model
{

    static $rules = [
		'code' => 'required',
		'status' => 'required',
    ];


    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['isActive','code','department_id','started_at','ended_at','status','created_by','updated_by'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function department()
    {
        return $this->hasOne('App\Models\Department', 'id', 'department_id');
    }


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function inventoryDetails()
    {
        return $this->hasMany('App\Models\InventoryDetail', 'inventory_session_id', 'id');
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



}
