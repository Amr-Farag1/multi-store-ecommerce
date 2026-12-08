<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Order extends Model
{
    protected $fillable = [
        'store_id',
        'user_id',
        'payment_method',
        'status',
        'payment_status',
        'total',
        'shipping',
        'tax',
        'discount',
    ];
    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class)->withDefault([
            'name' => 'Guest Customer'
        ]);
    }
    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_items', 'order_id', 'product_id', 'id', 'id')
            ->using(OrderItem::class)->as('order_item')
            ->withPivot([
                'product_name',
                'price',
                'quantity',
                'options',
            ]);
    }
    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }
    public function addresses()
    {
        return $this->hasMany(OrderAdress::class);
    }
    public function billingAddress()
    {
        return $this->hasOne(OrderAdress::class, 'order_id', 'id')
            ->where('type', '=', 'billing');
    }
    public function shippingAddress()
    {
        return $this->hasOne(OrderAdress::class, 'order_id', 'id')
            ->where('type', '=', 'shipping');
    }

    public function delivery(){
        return $this->hasOne(Delivery::class);
    }
    protected static function booted()
    {
        static::creating(function (Order $order) {
            $order->number = Order::getNextOrderNumber();
        });
    }
    public static function getNextOrderNumber()
    {
        $year = Carbon::now()->year;
        $number = Order::whereYear('created_at', $year)->max('number');
        if ($number) {
            return $number + 1;
        }
        return $year . '0001';
    }
}
