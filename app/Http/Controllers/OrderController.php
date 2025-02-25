<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function create(Request $request)
    {
        $cart = $request->input('cart');
        $discount_thb_amount = $request->input('discount_thb_amount');
        $discount_mmk_amount = $request->input('discount_mmk_amount');

        $orderModel = new Order();
        $productModel = new Product();
        $cartModel = new Cart();
        $orderDetailModel = new OrderDetail();

        if (!$cart || count($cart) == 0) {
            return response()->json(['success' => false, 'message' => 'Cart is empty'], 400);
        }

        DB::beginTransaction();

        try {
            $total_thb_amount = 0;
            $total_mmk_amount = 0;
            $orderItems = [];

            foreach ($cart as $product_id => $item) {
                $qty = $item['qty'];
                $stock = $item['stock'];
                $product = $productModel->getInfoByProductId($product_id);

                if (!$product || $qty > $product->product_qty) {
                    return response()->json(['success' => false, 'message' => 'Invalid product or quantity'], 400);
                }

                $total_price = $product->product_price * $qty;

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
                    'currency_type' => $product->currency_type,
                    'total' => $total_price,
                ];

                // Separate total amount calculation based on currency type
                if ($product->currency_type == 0) { // THB
                    $total_thb_amount += $total_price;
                } else { // MMK
                    $total_mmk_amount += $total_price;
                }

                // Update product stock
                $updata['product_id'] = $product_id;
                $updata['product_qty'] = $stock - $qty;
                $productModel->updateProduct($updata);

                $cartModel->deleteCart(Auth::id(), $product_id);
            }

            $arr_data['user_id'] = Auth::id();
            $arr_data['discount_thb_amount'] = $discount_thb_amount;
            $arr_data['discount_mmk_amount'] = $discount_mmk_amount;
            $arr_data['total_thb_amount'] = $total_thb_amount - $discount_thb_amount;
            $arr_data['total_mmk_amount'] = $total_mmk_amount - $discount_mmk_amount;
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
        $order = $orderModel->getInfoByOrderId($order_id);
        $user = User::find($order->user_id);
        $order->order_detail = $order->orderDetail();
        return view('order.order', [
            'order' => $order,
            'user' => $user,
        ]);
    }
}