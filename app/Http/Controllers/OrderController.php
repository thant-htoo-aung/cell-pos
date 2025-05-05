<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CurrencyRate;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function create(Request $request)
    {
        $cart = $request->input('cart');
        $discount_thb_amount = $request->input('discount_thb_amount', 0);
        $discount_mmk_amount = $request->input('discount_mmk_amount', 0);

        $orderModel = new Order();
        $productModel = new Product();
        $cartModel = new Cart();
        $orderDetailModel = new OrderDetail();
        $currencyRateModel = new CurrencyRate();
        $currency_rate = $currencyRateModel->getCurrencyRate(1);

        if (!$cart || count($cart) == 0) {
            return response()->json(['success' => false, 'message' => 'Cart is empty'], 400);
        }

        DB::beginTransaction();

        try {
            $total_thb_amount = 0;
            $total_mmk_amount = 0;
            $converted_total_price = 0;

            $orderItems = [];

            // Get currency rates
            $thb_rate = $currency_rate->thb_rate; // THB rate (e.g., 1 THB = 1 THB)
            $mmk_rate = $currency_rate->mmk_rate; // MMK rate (e.g., 1 THB = 50 MMK)

            foreach ($cart as $item) {
                $product_id = $item['product_id']; // Get product_id from cart item
                $qty = $item['qty'];
                $stock = $item['stock'];
                $product = $productModel->getInfoByProductId($product_id);

                if (!$product || $qty > $product->product_qty) {
                    return response()->json(['success' => false, 'message' => 'Invalid product or quantity'], 400);
                }

                $cart_currency_type = $item['currency_type']; // Currency type from cart
                $db_currency_type = $product->currency_type; // Currency type from database

                // Calculate total price based on the product's price in the database
                $total_price = $product->product_price * $qty;

                // Perform currency conversion only if cart currency type differs from database currency type
                if ($cart_currency_type != $db_currency_type) {
                    if ($cart_currency_type == 1) { // Cart currency is MMK, database currency is THB
                        $converted_total_price = $total_price * $mmk_rate; // Convert THB to MMK
                    } else { // Cart currency is THB, database currency is MMK
                        $converted_total_price = $total_price / $thb_rate; // Convert MMK to THB
                    }
                }

                // Add to the respective total amount based on the cart's currency type
                if ($db_currency_type == 0) { // THB
                    $total_thb_amount += $total_price;
                } else { // MMK
                    $total_mmk_amount += $total_price;
                }

                $orderItems[] = [
                    'product_id' => $product_id,
                    'product_name' => $item['name'],
                    'product_quantity' => $qty,
                    'product_code' => $product->product_code,
                    'product_brand' => $product->product_brand,
                    'product_model' => $product->product_model,
                    'product_color' => $product->product_color,
                    'product_ram' => $product->product_ram,
                    'product_rom' => $product->product_rom,
                    'product_type' => $product->product_type,
                    'product_cost' => $product->product_cost,
                    'product_price' => $product->product_price,
                    'currency_type' => $db_currency_type,
                    'total' => $total_price,
                    'updated_currency_type' => $cart_currency_type,
                    'converted_total' => $converted_total_price,
                ];

                // Update product stock
                $updata['product_id'] = $product_id;
                $updata['product_qty'] = $stock - $qty;
                $productModel->updateProduct($updata);

                $cartModel->deleteCart(Auth::id(), $product_id);
            }

            // Apply discounts and calculate final totals
            $arr_data['user_id'] = Auth::id();
            $arr_data['discount_thb_amount'] = $discount_thb_amount;
            $arr_data['discount_mmk_amount'] = $discount_mmk_amount;
            $arr_data['total_thb_amount'] = $total_thb_amount - $discount_thb_amount;
            $arr_data['total_mmk_amount'] = $total_mmk_amount - $discount_mmk_amount;

            // Create the order
            $order = $orderModel->createOrder($arr_data);

            // Save order details
            foreach ($orderItems as $item) {
                $item['order_id'] = $order->order_id;
                $orderDetailModel->createOrderDetail($item);
            }

            DB::commit();
            Log::info('Successful Order Log: ' . $order);
            return response()->json(['success' => true, 'message' => 'Order placed successfully', 'order' => $order]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order creation failed:', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to place order', 'error' => $e->getMessage()], 500);
        }
    }

    public function view(Request $request, $order_id): View
    {
        $orderModel = new Order();
        $settingModel = new Setting();
        $setting = $settingModel->getSettingInfo(1);
        $order = $orderModel->getInfoByOrderId($order_id);
        $user = User::find($order->user_id);
        $order->order_detail = $order->orderDetail;
    
        // 📁 Create directory
        $dateFolder = now()->format('Y-m-d');
        $fileName = $order->order_code . '.csv';
        $directory = storage_path("app/orders/{$dateFolder}");
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }
        $csvPath = "{$directory}/{$fileName}";
    
        // Start writing CSV
        $csvData = [];
    
        // Order 
    
        $csvData[] = ['Order Code', $order->order_code];
        $csvData[] = ['Order Date', $order->created_at];
        $csvData[] = ['Cashier', $user->name];
        $csvData[] = [];
    
        // THB Products
        $thbItems = $order->order_detail->where('currency_type', 0);
        if ($thbItems->isNotEmpty()) {
            $csvData[] = ['THB Products'];
            $csvData[] = ['#', 'Product', 'Quantity', 'Price (THB)', 'Total (THB)', 'Converted Total (THB)'];
    
            foreach ($thbItems as $index => $item) {
                $productName = $item->product_type == 0
                    ? "{$item->product_brand}, {$item->product_model}, {$item->product_color}, {$item->product_ram}, {$item->product_rom} | {$item->product_code}"
                    : $item->product_name;
    
                $csvData[] = [
                    $index + 1,
                    $productName,
                    $item->product_qty,
                    number_format($item->product_price, 2),
                    number_format($item->total, 2),
                    $item->converted_total ? number_format($item->converted_total, 2) : '-'
                ];
            }
    
            // THB Discounts and Totals
            $csvData[] = [];
            if ($order->discount_thb_amount != 0) {
                $csvData[] = ['Discount (THB)', number_format($order->discount_thb_amount, 2)];
            }
            $csvData[] = ['Net Total (THB)', number_format($order->total_thb_amount, 2)];
            $csvData[] = [];
        }
    
        // MMK Products
        $mmkItems = $order->order_detail->where('currency_type', 1);
        if ($mmkItems->isNotEmpty()) {
            $csvData[] = ['MMK Products'];
            $csvData[] = ['#', 'Product', 'Quantity', 'Price (MMK)', 'Total (MMK)', 'Converted Total (MMK)'];
    
            foreach ($mmkItems as $index => $item) {
                $productLines = [];
                $productLines[] = "Name: {$item->product_name}";
                if ($item->product_type == 0) {
                    $productLines[] = "IMEI: {$item->product_code}";
                    $productLines[] = "Brand: {$item->product_brand}";
                    $productLines[] = "Model: {$item->product_model}";
                    $productLines[] = "Color: {$item->product_color}";
                    $productLines[] = "Ram: {$item->product_ram}";
                    $productLines[] = "Storage: {$item->product_rom}";
                }
                $productDesc = implode(" | ", $productLines);
    
                $csvData[] = [
                    $index + 1,
                    $productDesc,
                    $item->product_qty,
                    number_format($item->product_price, 2),
                    number_format($item->total, 2),
                    $item->converted_total ? number_format($item->converted_total, 2) : '-'
                ];
            }
    
            // MMK Discounts and Totals
            $csvData[] = [];
            if ($order->discount_mmk_amount != 0) {
                $csvData[] = ['Discount (MMK)', number_format($order->discount_mmk_amount, 2)];
            }
            $csvData[] = ['Net Total (MMK)', number_format($order->total_mmk_amount, 2)];
        }
    
        // Write CSV
        $handle = fopen($csvPath, 'w');
        foreach ($csvData as $row) {
            fputcsv($handle, $row);
        }
        fclose($handle);
    
        return view('order.order', [
            'order' => $order,
            'user' => $user,
            'setting' => $setting,
        ]);
    }
}