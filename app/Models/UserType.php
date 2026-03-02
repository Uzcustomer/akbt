<?php

namespace App\Models;

use App\Traits\CacheableModel;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Astrotomic\Translatable\Translatable;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
/**
 * Class UserType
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
 * @property User $user
 * @property User $userBy
 * @property UserTypeTranslation[] $userTypeTranslations
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class UserType extends Model implements TranslatableContract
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
    public function userTypeTranslations()
    {
        return $this->hasMany('App\Models\UserTypeTranslation', 'user_type_id', 'id');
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
            return $this->hasMany('App\Models\UserProfile', 'user_type_id', 'id')->where('organization_id', '=', $organization_id);
        }else{
            return $this->hasMany('App\Models\UserProfile', 'user_type_id', 'id');
        }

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

    public static function createOrUpdateByTitle($title, $locale = 'uz')
    {
        $checkExist = self::whereHas('translations', function ($q) use ($title) {
            $q->where('title', $title)
                ->where('locale', 'uz'); // kerakli til
        })->first();
        if ($checkExist == null) {
            $model = self::create(
                [
                    'organization_id'   => 1,
                    'branch_id'         => 1,
                    'isActive'          => true,
                ]
            );

            // 2. Tarjimani yangilash yoki yaratish
            $facultyTranslation = UserTypeTranslation::create(
                [
                    'user_type_id' => $model->id,
                    'locale'     => $locale,
                    'title' => $title,
                    'slug'  => null,
                ]
            );
            return $model;
        }else{
            return $checkExist;
        }

    }

}
