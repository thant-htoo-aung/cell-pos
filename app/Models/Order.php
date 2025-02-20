<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Order extends Model
{
    use SoftDeletes;
    public $incrementing  = FALSE;
    protected $table      = 't_order';
    protected $primaryKey = ['user_id','order_id'];
    protected $fillable = [
        'user_id',
        'order_id',
        'order_code',
        'cart_data',
        'total_thb_amount',
        'total_mmk_amount',
    ];

    protected $casts = [
        'cart_data' => 'array', // Automatically convert JSON to array
    ];

    public function getInfoByOrderId($order_id)
    {
        return Order::where('order_id', $order_id)->first();
    }

    public function createOrder($arr_data)
    {
        try {
            $order = new Order([
                'user_id' => $arr_data['user_id'],
                'order_id' => $this->getNextOrderId(),
                'order_code' => 'ORD-' . strtoupper(Str::random(8)), // Unique order code
                'cart_data' => $arr_data['cart_data'],
                'total_thb_amount' => $arr_data['total_thb_amount'] ?? null,
                'total_mmk_amount' => $arr_data['total_mmk_amount'] ?? null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
            $order->save();
            return $order;
        } catch (\Exception $e) {
            // Handle the exception and return an error response
            return ['error' => $e->getMessage()];
        }
    }

    public function getNextOrderId()
    {
        return Order::withTrashed()->max('order_id')+1;
    }
}