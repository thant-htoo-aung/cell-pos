<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubCategoryUpdateRequest;
use App\Models\MainCategory;
use App\Models\SubCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class SubCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $subCategoryModel = new SubCategory();
        $sub_categories = $subCategoryModel->getAllSubCategories()->paginate(10);
        return view('sub_category.sub_category', [
            'sub_categories' => $sub_categories,
        ]);
    }

    public function view(Request $request, $sub_category_id): View
    {
        $user_id = $request->user()->id;
        $sub_category = $this->getSubCategoryInfo($sub_category_id);
        return view('sub_category.sub_category_view', [
            'sub_category' => $sub_category,
        ]);
    }

    public function add(Request $request): View
    {
        $mainCategoryModel =  new MainCategory();
        $main_categories = $mainCategoryModel->getAllMainCategories()->get();
        return view('sub_category.sub_category_add', [
            'main_categories' => $main_categories,
        ]);
    }

    public function edit(Request $request, $sub_category_id): View
    {
        $user_id = $request->user()->id;
        $sub_category = $this->getSubCategoryInfo($sub_category_id);
        $mainCategoryModel =  new MainCategory();
        $main_categories = $mainCategoryModel->getAllMainCategories()->get();
        return view('sub_category.sub_category_edit', [
            'sub_category' => $sub_category,
            'main_categories' => $main_categories,
        ]);
    }

    public function create(SubCategoryUpdateRequest $request): RedirectResponse
    {
        $arr_data = $request->all();

        // Create a new sub_category
        $subCategoryModel = new SubCategory();
        $result = $subCategoryModel->createSubCategory($arr_data);
        if(isset($result['error'])){
            return Redirect::route('sub_category')->with('error', 'Failed to create sub category: ' . $result['error'])->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return Redirect::route('sub_category');
    }

    public function update(SubCategoryUpdateRequest $request, $sub_category_id): RedirectResponse
    {
        $arr_data = $request->all();
        $subCategoryModel = new SubCategory();
        $sub_category = $this->getSubCategoryInfo($sub_category_id);

        if (!$sub_category) {
            return Redirect::route('sub_category')->with('error', 'sub category not found')->setStatusCode(Response::HTTP_NOT_FOUND);
        }

        // Update the sub category with the validated data
        $up_data['sub_category_id'] = $sub_category['sub_category_id'];
        $up_data['main_category_id'] = $arr_data['main_category_id'];
        $up_data['sub_category_name'] = $arr_data['sub_category_name'];
        $result = $subCategoryModel->updateSubCategory($up_data);

        if(isset($result['error'])){
            return Redirect::route('sub_category')->with('error', 'Failed to update sub category: ' . $result['error'])->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return Redirect::route('sub_category');
    }

    public function getSubCategoryInfo($sub_category_id)
    {
        $subCategoryModel = new SubCategory();
        $sub_category = $subCategoryModel->getInfoBySubCategoryId($sub_category_id);

        if (!$sub_category) {
            return Redirect::route('sub_category')->with('error', 'Sub category not found')->setStatusCode(Response::HTTP_NOT_FOUND);
        }

        return $sub_category;
    }

    public function destroy(Request $request, $sub_category_id): RedirectResponse
    {
        $user_id = $request->user()->id;
        $subCategoryModel = new SubCategory();
        $sub_category = $this->getSubCategoryInfo($sub_category_id);
        $result = $subCategoryModel->deleteSubCategory($sub_category['sub_category_id']);

        if(isset($result['error'])){
            return Redirect::route('sub_category')->with('error', 'Failed to delete sub category: ' . $result['error'])->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return Redirect::route('sub_category');
    }
}