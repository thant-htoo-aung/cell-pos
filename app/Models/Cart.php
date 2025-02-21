<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Cart extends Model
{
    use SoftDeletes;
    public $incrementing  = FALSE;
    protected $table      = 't_cart';
    protected $primaryKey = ['cart_id'];
    protected $fillable = [
        'cart_id',
        'user_id',
        'product_id',
        'quantity',
        'stock',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function checkCartItem($arr_data)
    {
        return Cart::where('user_id', $arr_data['user_id'])->where('product_id', $arr_data['product_id'])->first();
    }

    public function getCartInfoByuserId($user_id)
    {
        return DB::table('t_cart')
                ->join('t_product', 't_cart.product_id', '=', 't_product.product_id') // Manual join
                ->where('t_cart.user_id', $user_id)
                ->select('t_cart.*', 't_product.product_name')
                ->get();
    }

    public function createCart($arr_data)
    {
        try {
            $cart = new Cart([
                'cart_id' => $this->getNextCartId(),
                'user_id' => $arr_data['user_id'],
                'product_id' => $arr_data['product_id'],
                'quantity' => $arr_data['quantity'],
                'stock' => $arr_data['stock'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
            $cart->save();
            return $cart;
        } catch (\Exception $e) {
            // Handle the exception and return an error response
            return ['error' => $e->getMessage()];
        }
    }

    public function increaseCartItem($arr_data)
    {
        return Cart::where('user_id', $arr_data['user_id'])->where('product_id', $arr_data['product_id'])->update(['quantity' => $arr_data['quantity'] + 1]);
    }

    public function decreaseCartItem($arr_data)
    {
        return Cart::where('user_id', $arr_data['user_id'])->where('product_id', $arr_data['product_id'])->update(['quantity' => $arr_data['quantity'] - 1]);
    }

    public function deleteCart($user_id, $product_id)
    {
        try {
            return Cart::where('user_id', $user_id)->where('product_id', $product_id)->forceDelete();
        } catch (\Exception $e) {
            // Handle the exception and return an error response
            return ['error' => $e->getMessage()];
        }
    }

    public function getNextCartId()
    {
        return Cart::withTrashed()->max('cart_id')+1;
    }
}
