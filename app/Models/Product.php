<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    public $incrementing  = FALSE;
    protected $table      = 't_product';
    protected $primaryKey = ['main_category_id','sub_category_id','product_id'];
    protected $fillable   = [
        'main_category_id',
        'sub_category_id',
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
    ];

    public function getAllProducts()
    {
        return Product::orderBy('product_id', 'asc')->paginate(10);
    }

    public function getInfoByProductId($product_id)
    {
        return Product::where('product_id', $product_id)->first();

    }

    public function createProduct($arr_data)
    {
        try {
            $product = new Product([
                'main_category_id' => $arr_data['main_category_id'],
                'sub_category_id' => $arr_data['sub_category_id'],
                'product_id' => $this->getNextProductId(),
                'product_type' => $arr_data['product_type'] ?? 0,
                'product_name' => $arr_data['product_name'] ?? null,
                'product_code' => $arr_data['product_code'] ?? null,
                'product_brand' => $arr_data['product_brand'] ?? null,
                'product_model' => $arr_data['product_model'] ?? null,
                'product_color' => $arr_data['product_color'] ?? null,
                'product_ram' => $arr_data['product_ram'] ?? null,
                'product_rom' => $arr_data['product_rom'] ?? null,
                'currency_type' => $arr_data['currency_type'] ?? 1,
                'product_cost' => $arr_data['product_cost'] ?? null,
                'product_price' => $arr_data['product_price'] ?? null,
                'product_qty' => $arr_data['product_qty'] ?? 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
            $product->save();
            return $product;
        } catch (\Exception $e) {
            // Handle the exception and return an error response
            return ['error' => $e->getMessage()];
        }
    }

    public function updateProduct($arr_data)
    {
        try {
            $arr_data['updated_at'] = Carbon::now();
            $product = Product::where('product_id', $arr_data['product_id'])->update($arr_data);
            return $product;
        } catch (\Exception $e) {
            // Handle the exception and return an error response
            return ['error' => $e->getMessage()];
        }
    }

    public function deleteProduct($product_id)
    {
        try {
            return Product::where('product_id', $product_id)->delete();
        } catch (\Exception $e) {
            // Handle the exception and return an error response
            return ['error' => $e->getMessage()];
        }
    }

    public function getNextProductId()
    {
        return Product::withTrashed()->max('product_id')+1;
    }
}