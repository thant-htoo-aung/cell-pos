<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(Request $request): View
    {
        $settingModel = new Setting();
        $setting = $settingModel->getSettingInfo(1);
        return view('setting.setting', [
            'setting' => $setting,
        ]);
    }

    public function update(Request $request): View
    {
        $arr_data = $request->all();
        $settingModel = new Setting();
        $up_data['shop_name'] = $arr_data['shop_name'];
        $up_data['shop_address'] = $arr_data['shop_address'];
        $up_data['email'] = $arr_data['email'];
        $up_data['shop_ph1'] = $arr_data['shop_ph1'];
        $up_data['shop_ph2'] = $arr_data['shop_ph2'];
        $up_data['shop_text'] = $arr_data['shop_text'];
        $up_data['setting_id'] = 1;
        $settingModel->updateSetting($up_data);
        $setting = $settingModel->getSettingInfo($up_data['setting_id']);
        return view('setting.setting', [
            'setting' => $setting,
        ]);
    }
}
