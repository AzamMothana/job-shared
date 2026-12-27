<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\JopVacancy;
use App\Models\JopApplication;

class Company extends Model
{
    
    use HasFactory, HasUuids , SoftDeletes;

    protected $table = 'companies';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'name',
        'address',
        'industry',
        'website',
        'ownerId',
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

    public function owner()
    {
        return $this->belongsTo(User::class, 'ownerId' , 'id');
    }

    public function jopVacancies()
    {
        return $this->hasMany(JopVacancy::class, 'companyId' , 'id');
    }

    public function jobApplications()
    {
        return $this->hasManyThrough(JopApplication::class, JopVacancy::class, 'companyId', 'jopVacancyId', 'id', 'id');
    }
}
