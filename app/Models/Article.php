<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $table = 'Articles';
    public $timestamps = false;

    protected $fillable = [
        'Title',
        'Slug',
        'Summary',
        'Content',
        'ImageUrl',
        'CreatedDate'
    ];

    protected $casts = [
        'CreatedDate' => 'datetime',
    ];
}
