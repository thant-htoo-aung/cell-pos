<?php

namespace App\Http\Controllers;

use App\Http\Requests\MainCategoryUpdateRequest;
use App\Models\MainCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class MainCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $mainCategoryModel = new MainCategory();
        $main_categories = $mainCategoryModel->getAllMainCategories()->paginate(10);
        return view('main_category.main_category', [
            'main_categories' => $main_categories,
        ]);
    }

    public function view(Request $request, $main_category_id): View
    {
        $user_id = $request->user()->id;
        $main_category = $this->getMainCategoryInfo($main_category_id);
        return view('main_category.main_category_view', [
            'main_category' => $main_category,
        ]);
    }

    public function add(Request $request): View
    {
        return view('main_category.main_category_add', [

        ]);
    }

    public function edit(Request $request, $main_category_id): View
    {
        $user_id = $request->user()->id;
        $main_category = $this->getMainCategoryInfo($main_category_id);
        return view('main_category.main_category_edit', [
            'main_category' => $main_category,
        ]);
    }

    public function create(MainCategoryUpdateRequest $request): RedirectResponse
    {
        $arr_data = $request->all();

        // Create a new main_category
        $mainCategoryModel = new MainCategory();
        $result = $mainCategoryModel->createMainCategory($arr_data);
        if(isset($result['error'])){
            return Redirect::route('main_category')->with('error', 'Failed to create main category: ' . $result['error'])->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return Redirect::route('main_category');
    }

    public function update(MainCategoryUpdateRequest $request, $main_category_id): RedirectResponse
    {
        $arr_data = $request->all();
        $mainCategoryModel = new MainCategory();
        $main_category = $this->getMainCategoryInfo($main_category_id);

        if (!$main_category) {
            return Redirect::route('main_category')->with('error', 'main category not found')->setStatusCode(Response::HTTP_NOT_FOUND);
        }

        // Update the main category with the validated data
        $up_data['main_category_id'] = $main_category['main_category_id'];
        $up_data['main_category_name'] = $arr_data['main_category_name'];
        $result = $mainCategoryModel->updateMainCategory($up_data);

        if(isset($result['error'])){
            return Redirect::route('main_category')->with('error', 'Failed to update main category: ' . $result['error'])->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return Redirect::route('main_category');
    }

    public function getMainCategoryInfo($main_category_id)
    {
        $mainCategoryModel = new MainCategory();
        $main_category = $mainCategoryModel->getInfoByMainCategoryId($main_category_id);

        if (!$main_category) {
            return Redirect::route('main_category')->with('error', 'Main category not found')->setStatusCode(Response::HTTP_NOT_FOUND);
        }

        return $main_category;
    }

    public function destroy(Request $request, $main_category_id): RedirectResponse
    {
        $user_id = $request->user()->id;
        $mainCategoryModel = new MainCategory();
        $main_category = $this->getMainCategoryInfo($main_category_id);
        $result = $mainCategoryModel->deletemainCategory($main_category['main_category_id']);

        if(isset($result['error'])){
            return Redirect::route('main_category')->with('error', 'Failed to delete main category: ' . $result['error'])->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return Redirect::route('main_category');
    }
}