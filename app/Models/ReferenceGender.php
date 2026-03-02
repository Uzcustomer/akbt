<?php

namespace App\Models;

use App\Traits\CacheableModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Astrotomic\Translatable\Translatable;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Illuminate\Support\Facades\Cache;

/**
 * Class ReferenceGender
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
 * @property ReferenceGenderTranslation[] $referenceGenderTranslations
 * @property User $user
 * @property User $userBy
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ReferenceGender extends Model implements TranslatableContract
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
    public function referenceGenderTranslations()
    {
        return $this->hasMany('App\Models\ReferenceGenderTranslation', 'reference_gender_id', 'id');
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
        foreach (config('app.locales') as $k => $locale) {
            $rules['title_' . $k] = 'required';
        }
        return $rules;
    }

    public static function getGenderTitleById($id){
        if (!$id) {
            return __('Not selected');
        }

        $locale = app()->getLocale();
        $cacheKey = "reference_gender_title_{$id}_{$locale}";

        return Cache::remember($cacheKey, 86400, function () use ($id, $locale) {
            $model = ReferenceGenderTranslation::where('reference_gender_id', $id)
                ->where('locale', $locale)
                ->first();

            return $model ? $model->title : __('Not selected');
        });
    }

    public static function getGenderIdByHemisCode($code){
        $checkExist = self::where('code', $code)->first();

        if ($checkExist != null) {
            return $checkExist->id;
        }else{
            return null;
        }
    }
 /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function users()
    {
        $user = Auth::user();
        $profile = $user->profile;
        $roles = Auth::user()->getRoleNames()->toArray();
        if (!in_array("SuperAdmin", $roles)) {
            $organization_id = $profile->organization_id;
            return $this->hasMany('App\Models\UserProfile', 'gender_id', 'id')->where('organization_id', '=', $organization_id);
        }else{
            return $this->hasMany('App\Models\UserProfile', 'gender_id', 'id');
        }
    }
    public static function createOrUpdateByHemisCode($data)
    {
        $model = self::updateOrCreate(
            ['code' => $data['code']], // Check by student ID
            [

                'isActive' => true,
                'uz' => [
                    "title" => $data['name'],
                    "locale" => "uz",
                    "slug" => null
                ],
            ]
        );
        return $model;
    }
}
