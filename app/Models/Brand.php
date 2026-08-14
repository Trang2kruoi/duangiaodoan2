<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $table = 'Brands';
    public $timestamps = false;

    protected $fillable = [
        'Name',
        'Description',
        'Logo'
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'BrandId', 'Id');
    }
}
