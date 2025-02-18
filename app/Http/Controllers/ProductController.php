<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductUpdateRequest;
use App\Models\MainCategory;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $productModel = new Product();
        $products = $productModel->getAllProducts();
        return view('product.product', [
            'products' => $products,
        ]);
    }

    public function productList(Request $request): View
    {
        $mainCategoryModel = new MainCategory();
        $main_categories = $mainCategoryModel->getAllMainCategories();

        $filteredProducts = Product::query()
            ->leftJoin('t_product_category', 't_product.main_category_id', '=', 't_product_category.main_category_id')
            ->select('t_product.*');

        // Filter by product category ID
        if ($request->has('main_category_id') && $request->main_category_id) {
            $filteredProducts->where('t_product_category.main_category_id', $request->main_category_id);
        }

        // Filter by search term in product_name
        if ($request->has('search_word') && $request->search_word) {
            $search_word = strtolower($request->search_word);
            $filteredProducts->where(function ($query) use ($search_word) {
                $query->whereRaw('LOWER(t_product.product_name) LIKE ?', ['%' . $search_word . '%']);
            });
        }

        $filteredProducts = $filteredProducts->paginate(10)->appends($request->query());

        return view('product.product_list', [
            'main_categories' => $main_categories,
            'filteredProducts' => $filteredProducts,
        ]);
    }

    public function view(Request $request, $product_id): View
    {
        $user_id = $request->user()->id;
        $product = $this->getProductInfo($product_id);
        return view('product.product_view', [
            'product' => $product,
        ]);
    }

    public function add(Request $request): View
    {
        $mainCategoryModel =  new MainCategory();
        $main_categories = $mainCategoryModel->getAllMainCategories();
        $subCategoryModel =  new SubCategory();
        $sub_categories = $subCategoryModel->getAllSubCategories();
        return view('product.product_add', [
            'main_categories' => $main_categories,
            'sub_categories' => $sub_categories,
        ]);
    }

    public function edit(Request $request, $product_id): View
    {
        $user_id = $request->user()->id;
        $product = $this->getProductInfo($product_id);
        $mainCategoryModel =  new MainCategory();
        $main_categories = $mainCategoryModel->getAllMainCategories();
        $subCategoryModel =  new SubCategory();
        $sub_categories = $subCategoryModel->getAllSubCategories();
        return view('product.product_edit', [
            'product' => $product,
            'main_categories' => $main_categories,
            'sub_categories' => $sub_categories,
        ]);
    }

    public function create(ProductUpdateRequest $request): RedirectResponse
    {
        $arr_data = $request->all();

        // Create a new product
        $productModel = new Product();
        $result = $productModel->createProduct($arr_data);
        if (isset($result['error'])) {
            return Redirect::route('product')->with('error', 'Failed to create product: ' . $result['error'])->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return Redirect::route('product');
    }

    public function update(ProductUpdateRequest $request, $product_id): RedirectResponse
    {
        $arr_data = $request->all();
        $productModel = new Product();
        $product = $this->getProductInfo($product_id);

        if (!$product) {
            return Redirect::route('product')->with('error', 'product not found')->setStatusCode(Response::HTTP_NOT_FOUND);
        }

        // Update the product with the validated data
        $up_data['main_category_id'] = $arr_data['main_category_id'];
        $up_data['sub_category_id'] = $arr_data['sub_category_id'];
        $up_data['product_id'] = $product['product_id'];
        $up_data['product_name'] = $arr_data['product_name'];
        $up_data['product_code'] = $arr_data['product_code'];
        $up_data['product_price'] = $arr_data['product_price'];
        $up_data['product_qty'] = $arr_data['product_qty'];
        $up_data['display_flg'] = $arr_data['display_flg'];
        $up_data['product_description'] = $arr_data['product_description'];
        $result = $productModel->updateProduct($up_data);

        if (isset($result['error'])) {
            return Redirect::route('product')->with('error', 'Failed to update product: ' . $result['error'])->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return Redirect::route('product');
    }

    public function getProductInfo($product_id)
    {
        $productModel = new Product();
        $product = $productModel->getInfoByProductId($product_id);

        if (!$product) {
            return Redirect::route('product')->with('error', 'Product not found')->setStatusCode(Response::HTTP_NOT_FOUND);
        }

        return $product;
    }

    public function destroy(Request $request, $product_id): RedirectResponse
    {
        $user_id = $request->user()->id;
        $productModel = new Product();
        $product = $this->getProductInfo($product_id);
        $result = $productModel->deleteProduct($product['product_id']);

        if (isset($result['error'])) {
            return Redirect::route('product')->with('error', 'Failed to delete product: ' . $result['error'])->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return Redirect::route('product');
    }
}