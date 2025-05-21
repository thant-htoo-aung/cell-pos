<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Validator;

class Product extends Model
{
    use SoftDeletes;
    public $incrementing = FALSE;
    protected $table = 't_product';
    protected $primaryKey = ['main_category_id', 'sub_category_id', 'product_id'];
    protected $fillable = [
        'main_category_id',
        'sub_category_id',
        'product_id',
        'product_type',
        'product_name',
        'product_code',
        'product_brand',
        'product_model',
        'product_color',
        'product_ram',
        'product_rom',
        'currency_type',
        'product_cost',
        'product_price',
        'product_qty',
    ];

    // Validation rules for CSV import
    public static $importRules = [
        'main_category_id' => 'required|integer|exists:t_main_category,main_category_id',
        'sub_category_id' => 'required|integer|exists:t_sub_category,sub_category_id',
        'product_id' => 'sometimes|integer', // Only required for updates
        'product_code' => 'required|string|max:50',
        'product_name' => 'required|string|max:255',
        'product_brand' => 'nullable|string|max:100',
        'product_model' => 'nullable|string|max:100',
        'product_color' => 'nullable|string|max:50',
        'product_ram' => 'nullable|string|max:20',
        'product_rom' => 'nullable|string|max:20',
        'product_cost' => 'required|numeric|min:0',
        'product_price' => 'required|numeric|min:0',
        'product_qty' => 'required|integer|min:0',
        'currency_type' => 'required|integer|between:1,3',
        'product_type' => 'nullable|integer',
    ];

    public static function validateImportData(array $data)
    {
        return Validator::make($data, self::$importRules);
    }

    public function getAllProducts()
    {
        return Product::orderBy('product_id', 'asc')->paginate(10);
    }

    public function getInfoByProductId($product_id)
    {
        return Product::where('product_id', $product_id)->first();
    }

    public function createProduct($arr_data)
    {
        try {
            $product = new Product([
                'main_category_id' => $arr_data['main_category_id'],
                'sub_category_id' => $arr_data['sub_category_id'],
                'product_id' => $this->getNextProductId(),
                'product_type' => $arr_data['product_type'] ?? 0,
                'product_name' => $arr_data['product_name'] ?? null,
                'product_code' => $arr_data['product_code'] ?? null,
                'product_brand' => $arr_data['product_brand'] ?? null,
                'product_model' => $arr_data['product_model'] ?? null,
                'product_color' => $arr_data['product_color'] ?? null,
                'product_ram' => $arr_data['product_ram'] ?? null,
                'product_rom' => $arr_data['product_rom'] ?? null,
                'currency_type' => $arr_data['currency_type'] ?? 1,
                'product_cost' => $arr_data['product_cost'] ?? null,
                'product_price' => $arr_data['product_price'] ?? null,
                'product_qty' => $arr_data['product_qty'] ?? 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
            $product->save();
            return $product;
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function updateProduct($arr_data)
    {
        try {
            $arr_data['updated_at'] = Carbon::now();
            $product = Product::where('product_id', $arr_data['product_id'])
                ->where('main_category_id', $arr_data['main_category_id'])
                ->where('sub_category_id', $arr_data['sub_category_id'])
                ->update($arr_data);
            return $product;
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function deleteProduct($product_id)
    {
        try {
            return Product::where('product_id', $product_id)->delete();
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function getNextProductId()
    {
        return Product::withTrashed()->max('product_id') + 1;
    }

    public static function processImport($filePath, $hasHeaders = true)
    {
        $results = [
            'total' => 0,
            'created' => 0,
            'updated' => 0,
            'skipped' => 0,
            'errors' => []
        ];

        $file = fopen($filePath, 'r');

        if ($hasHeaders) {
            $headers = fgetcsv($file);
            // Convert headers to snake_case if needed
            $headers = array_map(function ($header) {
                return str_replace(' ', '_', strtolower(trim($header)));
            }, $headers);
        }

        while (($row = fgetcsv($file)) !== false) {
            $results['total']++;

            try {
                if ($hasHeaders) {
                    if (count($headers) != count($row)) {
                        $results['errors'][$results['total']] = ['Header and row column count mismatch'];
                        $results['skipped']++;
                        continue;
                    }
                    $data = array_combine($headers, $row);
                } else {
                    $data = $row;
                }

                // Clean and prepare data
                $data = array_map(function ($value) {
                    return is_string($value) ? trim($value) : $value;
                }, $data);

                // Remove empty values
                $data = array_filter($data, function ($value) {
                    return $value !== '';
                });

                // Validate data
                $validator = self::validateImportData($data);

                if ($validator->fails()) {
                    $results['errors'][$results['total']] = $validator->errors()->all();
                    $results['skipped']++;
                    continue;
                }

                $validated = $validator->validated();

                // Check if product exists (using composite key: main_category_id, sub_category_id, product_code)
                $existingProduct = self::where('product_code', $validated['product_code'])
                    ->where('main_category_id', $validated['main_category_id'])
                    ->where('sub_category_id', $validated['sub_category_id'])
                    ->first();

                if ($existingProduct) {
                    // Update existing product if product_id is provided in CSV
                    if (!empty($validated['product_id'])) {
                        $validated['product_id'] = $existingProduct->product_id;
                    }
                    $existingProduct->updateProduct($validated);
                    $results['updated']++;
                } else {
                    // Create new product
                    $product = new self();
                    $product->createProduct($validated);
                    $results['created']++;
                }
            } catch (\Exception $e) {
                $results['errors'][$results['total']] = [$e->getMessage()];
                $results['skipped']++;
            }
        }

        fclose($file);
        return $results;
    }

    /**
     * Get the expected CSV headers for import
     */
    public static function getCsvHeaders()
    {
        return [
            'main_category_id',
            'sub_category_id',
            'product_id',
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
        ];
    }
}
