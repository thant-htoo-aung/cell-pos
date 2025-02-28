<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderDetail extends Model
{
    use SoftDeletes;
    public $incrementing  = FALSE;
    protected $table      = 't_order_detail';
    protected $primaryKey = ['order_id','order_detail_id'];
    protected $fillable   = [
        'order_id',
        'order_detail_id',
        'product_id',
        'product_type',
        'product_name',
        'product_code',
        'product_brand',
        'product_model',
        'product_color',
        'product_ram',
        'product_rom',
        'currency_type',
        'product_cost',
        'product_price',
        'product_qty',
        'total',
        'updated_currency_type',
        'converted_total',
    ];

    public function createOrderDetail($arr_data)
    {
        try {
            $orderDetail = new OrderDetail([
                'order_id' =>  $arr_data['order_id'],
                'order_detail_id' => $this->getNextOrderDetailId(),
                'product_id' => $arr_data['product_id'],
                'product_name' => $arr_data['product_name'],
                'product_qty' => $arr_data['product_quantity'],
                'product_code' => $arr_data['product_code'] ?? null,
                'product_brand' => $arr_data['product_brand'] ?? null,
                'product_model' => $arr_data['product_model'] ?? null,
                'product_color' => $arr_data['product_color'] ?? null,
                'product_ram' => $arr_data['product_ram'] ?? null,
                'product_rom' => $arr_data['product_rom'] ?? null,
                'currency_type' => $arr_data['currency_type'],
                'product_type' => $arr_data['product_type'],
                'product_cost' => $arr_data['product_cost'],
                'product_price' => $arr_data['product_price'],
                'total' => $arr_data['total'],
                'updated_currency_type' => $arr_data['updated_currency_type'] ?? null,
                'converted_total' => $arr_data['converted_total'] ?? null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
            $orderDetail->save();
            return $orderDetail;
        } catch (\Exception $e) {
            // Handle the exception and return an error response
            return ['error' => $e->getMessage()];
        }
    }

    public function getNextOrderDetailId()
    {
        return OrderDetail::withTrashed()->max('order_detail_id')+1;
    }
}
