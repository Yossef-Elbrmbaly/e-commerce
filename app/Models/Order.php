<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'total_price',
        'status',
        'address',
        'payment_method',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'قيد الانتظار',
            'shipped'   => 'تم الشحن',
            'delivered' => 'تم التوصيل',
            'cancelled' => 'ملغي',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'bg-yellow-50 text-yellow-600 border-yellow-100',
            'shipped'   => 'bg-blue-50 text-blue-600 border-blue-100',
            'delivered' => 'bg-green-50 text-green-600 border-green-100',
            'cancelled' => 'bg-red-50 text-red-500 border-red-100',
        };
    }
}
