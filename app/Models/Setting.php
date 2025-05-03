<?php

namespace App\Models;

use Carbon\Carbon;
use Hamcrest\Core\Set;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Setting extends Model
{
    use SoftDeletes;
    public $incrementing  = FALSE;
    protected $table      = 't_setting';
    protected $primaryKey = ['setting_id'];

    protected $fillable = [
        'setting_id',
        'shop_name',
        'shop_address',
        'email',
        'shop_ph1',
        'shop_ph2',
        'shop_text',
    ];

    public function getSettingInfo($setting_id){
        return Setting::where('setting_id', $setting_id)->first();
    }

    public function updateSetting($arr_data)
    {
        try {
            $arr_data['updated_at'] = Carbon::now();
            $setting = Setting::where('setting_id', $arr_data['setting_id'])->update($arr_data);
            return $setting;
        } catch (\Exception $e) {
            // Handle the exception and return an error response
            return ['error' => $e->getMessage()];
        }
    }
}
