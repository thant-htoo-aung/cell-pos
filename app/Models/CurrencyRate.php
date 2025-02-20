<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CurrencyRate extends Model
{
    use SoftDeletes;
    public $incrementing  = FALSE;
    protected $table      = 't_currency_rate';
    protected $primaryKey = ['currency_rate_id'];

    protected $fillable = [
        'currency_rate_id',
        'thb_rate',
        'mmk_rate',
        'updated_by',
    ];

    public function getCurrencyRate($currency_rate_id){
        return CurrencyRate::where('currency_rate_id', $currency_rate_id)->first();
    }

    public function updateCurrencyRate($arr_data)
    {
        try {
            $arr_data['updated_at'] = Carbon::now();
            $currency_rate = CurrencyRate::where('currency_rate_id', $arr_data['currency_rate_id'])->update($arr_data);
            return $currency_rate;
        } catch (\Exception $e) {
            // Handle the exception and return an error response
            return ['error' => $e->getMessage()];
        }
    }
}
