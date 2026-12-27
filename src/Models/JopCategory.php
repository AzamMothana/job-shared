<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\JopVacancy;

class JopCategory extends Model
{
     use HasFactory, HasUuids , SoftDeletes;

     protected $table = 'jop_categories';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'name',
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

    public function jopVacancies()
    {
        return $this->hasMany(JopVacancy::class, 'categoryId' , 'id');
    }
}
