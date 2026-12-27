<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\JopApplication;

class Resume extends Model
{
    
    use HasFactory, HasUuids , SoftDeletes;

    protected $table = 'resumes';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'filename',
        'fileUrl',
        'summary',
        'contactDetails',
        'education',
        'experience',
        'skills',
        'userId',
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


    public function user()
    {
        return $this->belongsTo(User::class, 'userId' , 'id');
    }

    public function jopApplications()
    {
        return $this->hasMany(JopApplication::class, 'resumeId' , 'id');
    }


}
