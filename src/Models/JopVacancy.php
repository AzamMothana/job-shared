<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;   
use App\Models\JopCategory;
use App\Models\Company;
use App\Models\JopApplication;


class JopVacancy extends Model
{
    use HasFactory, HasUuids , SoftDeletes;

    protected $table = 'jop_vacancies';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'title',
        'description',
        'location',
        'salary',
        'type',
        'viewCount',
        'jopCategoryId',
        'companyId',
    ];

    protected $dates = [
        'deleted_at',
    ];

    protected function casts()
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }

    public function jopCategory()
    {
        return $this->belongsTo(JopCategory::class, 'jopCategoryId' , 'id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'companyId' , 'id');
    }

    public function jopApplications()
    {
        return $this->hasMany(JopApplication::class, 'jopVacancyId' , 'id');
    }
}

