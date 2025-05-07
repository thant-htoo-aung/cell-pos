<?php

namespace App\Http\Controllers;

use App\Models\CurrencyRate;
use App\Models\MainCategory;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $mainCategoryModel = new MainCategory();
        $main_categories = $mainCategoryModel->getAllMainCategories()->get();
        $subCategoryModel = new SubCategory();
        $currencyRateModel = new CurrencyRate();
        $currecny_rate = $currencyRateModel->getCurrencyRate(1);

        $filteredProducts = Product::query()
            ->leftJoin('t_main_category', 't_product.main_category_id', '=', 't_main_category.main_category_id')
            ->leftJoin('t_sub_category', 't_product.sub_category_id', '=', 't_sub_category.sub_category_id')
            ->select('t_main_category.*','t_sub_category.*','t_product.*')
            ->where('t_product.product_qty', '!=' , 0)
            ->orderBy('t_main_category.main_category_id', 'asc');

        // Filter by main category ID
        if ($request->has('main_category_id') && $request->main_category_id) {
            $filteredProducts->where('t_main_category.main_category_id', $request->main_category_id);
            $sub_categories = $subCategoryModel->getAllSubCategoriesByMain($request->main_category_id)->get();
        }else{
            $sub_categories = $subCategoryModel->getAllSubCategories()->get();
        }

        // Filter by subcategory ID
        if ($request->has('sub_category_id') && $request->sub_category_id) {
            $filteredProducts->where('t_sub_category.sub_category_id', $request->sub_category_id);
        }

        // Filter by search term in product_code
        if ($request->has('search_word') && $request->search_word) {
            $search_word = strtolower($request->search_word);
            $filteredProducts->where(function ($query) use ($search_word) {
                $query->whereRaw('LOWER(t_product.product_name) LIKE ?', ['%' . $search_word . '%'])
                ->orWhereRaw('LOWER(t_product.product_code) LIKE ?', ['%' . $search_word . '%']);
            });
        }

        $filteredProducts = $filteredProducts->paginate(10)->appends($request->query());

        return view('dashboard', [
            'user' => $user,
            'main_categories' => $main_categories,
            'sub_categories' => $sub_categories,
            'filteredProducts' => $filteredProducts,
            'currecny_rate' => $currecny_rate,
        ]);
    }
}
