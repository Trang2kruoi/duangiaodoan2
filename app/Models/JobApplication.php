<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $table = 'JobApplications';
    public $timestamps = false;

    protected $fillable = [
        'RecruitmentPostId',
        'FullName',
        'Email',
        'PhoneNumber',
        'CVUrlOrText',
        'CoverLetter',
        'AppliedDate'
    ];

    protected $casts = [
        'AppliedDate' => 'datetime',
    ];

    public function recruitmentPost()
    {
        return $this->belongsTo(RecruitmentPost::class, 'RecruitmentPostId', 'Id');
    }
}
