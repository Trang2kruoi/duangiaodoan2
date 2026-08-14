<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'Products';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Name',
        'Slug',
        'SKU',
        'Price',
        'OriginalPrice',
        'Description',
        'Specifications',
        'ImageUrl',
        'IsFeatured',
        'IsSale',
        'IsBestSeller',
        'Stock',
        'CategoryId',
        'BrandId',
        'datasheet_url',
        'port_count',
        'has_poe'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'CategoryId', 'Id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'BrandId', 'Id');
    }

    // Workarounds for lowercase properties used in blade
    public function getIdAttribute() { return $this->attributes['Id']; }
    public function getNameAttribute() { return $this->attributes['Name'] ?? ''; }
    public function getPriceAttribute() { return $this->attributes['Price'] ?? 0; }
    public function getOriginalPriceAttribute() { return $this->attributes['OriginalPrice'] ?? null; }
    public function getImageUrlAttribute() { return $this->attributes['ImageUrl'] ?? ''; }
    public function getIsSaleAttribute() { return $this->attributes['IsSale'] ?? false; }
    public function getIsBestSellerAttribute() { return $this->attributes['IsBestSeller'] ?? false; }
    public function getCategoryIdAttribute() { return $this->attributes['CategoryId'] ?? 0; }
    public function getDescriptionAttribute() { return $this->attributes['Description'] ?? ''; }
    public function getSpecificationsAttribute() { return $this->attributes['Specifications'] ?? ''; }
}
