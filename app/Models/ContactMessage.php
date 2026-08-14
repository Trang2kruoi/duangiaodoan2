<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $table = 'ContactMessages';
    public $timestamps = false;

    protected $fillable = [
        'FullName',
        'Email',
        'PhoneNumber',
        'CompanyName',
        'CompanyScale',
        'ServiceNeeds',
        'Message',
        'CreatedDate'
    ];

    protected $casts = [
        'ServiceNeeds' => 'array',
    ];
}
