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
use Illuminate\Support\Facades\Storage;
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

    public function showImportForm(): View
    {
        return view('product.import');
    }

    public function processImport(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('csv_file');
        $path = $file->storeAs('csv_imports', 'import_' . time() . '.csv');

        try {
            $results = Product::processImport(storage_path('app/private/' . $path), true);

            // Delete the file after processing
            Storage::delete($path);

            return redirect()->route('product.import')
                ->with('import_results', $results)
                ->with('success', 'CSV import processed successfully.');
        } catch (\Exception $e) {
            Storage::delete($path);
            return back()->with('error', 'Error processing CSV: ' . $e->getMessage());
        }
    }

    public function downloadTemplateForType0()
    {
        $headers = [
            'Content-Type' => 'text/csv',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');

            // Add headers
            fputcsv($file, [
                'main_category_id',
                'sub_category_id',
                'product_id', // Leave empty for new products
                'product_code',
                'product_name',
                'product_brand',
                'product_model',
                'product_color',
                'product_ram',
                'product_rom',
                'product_cost',
                'product_price',
                'product_qty',
                'currency_type',
                'product_type',
            ]);

            // Add example row
            fputcsv($file, [
                '1', // main_category_id
                '1', // sub_category_id
                '', // product_id (empty for new)
                'PROD-001', // product_code
                'Sample Product', // product_name
                'Sample Brand', // product_brand
                'Model X', // product_model
                'Black', // product_color
                '8GB', // product_ram
                '256GB', // product_rom
                '100.00', // product_cost
                '150.00', // product_price
                '10', // product_qty
                '1', // currency_type
                '0', // product_type
            ]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

        public function downloadTemplateForType1And2()
    {
        $headers = [
            'Content-Type' => 'text/csv',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');

            // Add headers
            fputcsv($file, [
                'main_category_id',
                'sub_category_id',
                'product_id', // Leave empty for new products
                'product_code',
                'product_name',
                'product_cost',
                'product_price',
                'product_qty',
                'currency_type',
                'product_type',
            ]);

            // Add example row
            fputcsv($file, [
                '1', // main_category_id
                '1', // sub_category_id
                '', // product_id (empty for new)
                'PROD-001', // product_code
                'Sample Product', // product_name
                '100.00', // product_cost
                '150.00', // product_price
                '10', // product_qty
                '1', // currency_type
                '1', // product_type
            ]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
