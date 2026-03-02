<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;

/**
 * Class FormOfEducationTranslation
 *
 * @property $id
 * @property $locale
 * @property $form_of_education_id
 * @property $title
 * @property $slug
 *
 * @property FormOfEducation $formOfEducation
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class FormOfEducationTranslation extends Model
{
    protected $table = 'form_of_education_translations';

    use Sluggable;

    static $rules = [
		'locale' => 'required',
		'form_of_education_id' => 'required',
		'title' => 'required',
		'slug' => 'required',
    ];


    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['locale','form_of_education_id','title','slug'];
    public $timestamps = false;


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function formOfEducation()
    {
        return $this->hasOne('App\Models\FormOfEducation', 'id', 'form_of_education_id');
    }
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }


}
