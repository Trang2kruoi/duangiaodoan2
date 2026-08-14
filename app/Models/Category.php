<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'Categories';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Name',
        'Slug',
        'Description',
        'ParentId'
    ];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'ParentId', 'Id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'ParentId', 'Id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'CategoryId', 'Id');
    }
}
