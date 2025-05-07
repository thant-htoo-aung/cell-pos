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
        $mainCategoryModel =  new MainCategory();
        $main_categories = $mainCategoryModel->getAllMainCategories()->get();
        return view('product.product', [
            'products' => $products,
            'main_categories' => $main_categories,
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
        $main_categories = $mainCategoryModel->getAllMainCategories()->get();
        $subCategoryModel =  new SubCategory();
        $sub_categories = $subCategoryModel->getAllSubCategories()->get();
        $rams = $this->getRams();
        $roms = $this->getRoms();
        return view('product.product_add', [
            'main_categories' => $main_categories,
            'sub_categories' => $sub_categories,
            'rams' => $rams,
            'roms' => $roms,
        ]);
    }

    public function edit(Request $request, $product_id): View
    {
        $user_id = $request->user()->id;
        $product = $this->getProductInfo($product_id);
        $mainCategoryModel =  new MainCategory();
        $main_categories = $mainCategoryModel->getAllMainCategories()->get();
        $subCategoryModel =  new SubCategory();
        $sub_categories = $subCategoryModel->getAllSubCategoriesByMain($product->main_category_id)->get();
        $rams = $this->getRams();
        $roms = $this->getRoms();
        return view('product.product_edit', [
            'product' => $product,
            'main_categories' => $main_categories,
            'sub_categories' => $sub_categories,
            'rams' => $rams,
            'roms' => $roms,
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
        $up_data['product_type'] = $arr_data['product_type'];
        $up_data['product_name'] = $arr_data['product_name'];
        $up_data['product_code'] = $arr_data['product_code'] ?? null;
        $up_data['product_brand'] = $arr_data['product_brand'] ?? null;
        $up_data['product_model'] = $arr_data['product_model'] ?? null;
        $up_data['product_color'] = $arr_data['product_color'] ?? null;
        $up_data['product_ram'] = $arr_data['product_ram'] ?? null;
        $up_data['product_rom'] = $arr_data['product_rom'] ?? null;
        $up_data['currency_type'] = $arr_data['currency_type'] ?? 1;
        $up_data['product_cost'] = $arr_data['product_cost'] ?? null;
        $up_data['product_price'] = $arr_data['product_price'] ?? null;
        $up_data['product_qty'] = $arr_data['product_qty'] ?? 1;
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

    public function getRams()
    {
        $rams = [
            '0' => '1 GB',
            '1' => '2 GB',
            '2' => '3 GB',
            '3' => '4 GB',
            '4' => '5 GB',
            '5' => '6 GB',
            '6' => '7 GB',
            '7' => '8 GB',
            '8' => '9 GB',
            '9' => '10 GB',
            '10' => '11 GB',
            '11' => '12 GB',
        ];

        return $rams;
    }

    public function getRoms()
    {
        $roms = [
            '0' => '32 GB',
            '1' => '64 GB',
            '2' => '128 GB',
            '3' => '256 GB',
            '4' => '512 GB',
            '5' => '1 TB',
        ];

        return $roms;
    }

    public function scanProductCode(Request $request)
    {

        $request->validate(['product_code' => 'required|string']);
        $product = Product::where('product_code', $request->product_code)->first();
        
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ]);
        }
        
        return response()->json([
            'success' => true,
            'product' => $product
        ]);
    }

    public function getSubcategories($mainCategoryId)
    {
        $subcategories = SubCategory::where('main_category_id', $mainCategoryId)->get();
        return response()->json($subcategories);
    }
}