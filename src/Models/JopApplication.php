<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;

class JopApplication extends Model
{
    
    use HasFactory, HasUuids , SoftDeletes;

    protected $table = 'jop_applications';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'status',
        'aiGenratedScore',
        'aiGeneratedFeedback',
        'jopVacancyId',
        'userId',
        'resumeId',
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

    public function jopVacancy()
    {
        return $this->belongsTo(JopVacancy::class, 'jopVacancyId' , 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userId' , 'id');
    }

    public function resume()
    {
        return $this->belongsTo(Resume::class, 'resumeId' , 'id');
    }
}
