<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'Orders';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'FullName',
        'Email',
        'PhoneNumber',
        'ShippingAddress',
        'OrderNotes',
        'OrderDate',
        'TotalAmount',
        'PaymentMethod',
        'PaymentStatus'
    ];

    protected $casts = [
        'OrderDate' => 'datetime',
    ];

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'OrderId', 'Id');
    }
}
