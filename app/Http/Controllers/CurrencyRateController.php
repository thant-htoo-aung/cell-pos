<?php

namespace App\Http\Controllers;

use App\Models\CurrencyRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CurrencyRateController extends Controller
{
    public function index(Request $request): View
    {
        $currencyRateModel = new CurrencyRate();
        $currency_rate = $currencyRateModel->getCurrencyRate(1);
        return view('currency_rate.currency_rate', [
            'currency_rate' => $currency_rate,
        ]);
    }

    public function update(Request $request): View
    {
        $arr_data = $request->all();
        $currencyRateModel = new CurrencyRate();
        $up_data['thb_rate'] = $arr_data['thb_rate'];
        $up_data['mmk_rate'] = $arr_data['mmk_rate'];
        $user_name = $request->user()->name;
        $up_data['updated_by'] = $user_name;
        $up_data['currency_rate_id'] = 1;
        $currencyRateModel->updateCurrencyRate($up_data);
        $currency_rate = $currencyRateModel->getCurrencyRate($up_data['currency_rate_id']);
        return view('currency_rate.currency_rate', [
            'currency_rate' => $currency_rate,
        ]);
    }
}
