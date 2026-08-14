<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecruitmentPost extends Model
{
    protected $table = 'RecruitmentPosts';
    public $timestamps = false;

    protected $fillable = [
        'Title',
        'Department',
        'Location',
        'SalaryRange',
        'Description',
        'Requirements',
        'Benefits',
        'Deadline'
    ];

    protected $casts = [
        'Deadline' => 'datetime',
    ];

    public function jobApplications()
    {
        return $this->hasMany(JobApplication::class, 'RecruitmentPostId', 'Id');
    }
}
