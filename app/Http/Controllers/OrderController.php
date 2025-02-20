<?php

namespace App\Http\Controllers;

use App\Models\Order;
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
        $orderModel = new Order();
        $productModel = new Product();

        if (!$cart || count($cart) == 0) {
            return response()->json(['success' => false, 'message' => 'Cart is empty'], 400);
        }

        DB::beginTransaction();
    
        try {
            $total_amount = 0;
            $orderItems = [];
            foreach ($cart as $product_id => $item) {

                $qty = $item['qty'];
                $stock = $item['stock'];
                $product = $productModel->getInfoByProductId($product_id);

                if (!$product || $qty > $product->product_qty) {
                    return response()->json(['success' => false, 'message' => 'Invalid product or quantity'], 400);
                }

                $orderItems[] = [
                    'product_id' => $product_id,
                    'product_name' => $item['name'],
                    'product_quantity' => $qty,
                    'product_price' => $product->product_price,
                    'total' => $product->product_price * $qty,
                ];

                $total_amount += $product->product_price * $qty;

                $updata['product_id'] = $product_id;
                $updata['product_qty'] = $stock - $qty;
                $productModel->updateProduct($updata);
            }

            $arr_data['user_id'] = Auth::id();
            $arr_data['cart_data'] = json_encode($orderItems);
            $arr_data['total_amount'] = $total_amount;
            $order = $orderModel->createOrder($arr_data);

            DB::commit();
            Log::info('Sucessful Order Log: ' . $order);
            return response()->json(['success' => true, 'message' => 'Order placed successfully', 'order' => $order]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order creation failed:', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to place order', 'error' => $e->getMessage()], 500);
        }
    }

    public function view(Request $request, $order_id): View
    {
        $user_id = $request->user()->id;
        $orderModel = new Order();
        $order = $orderModel->getInfoByOrderId($order_id);
        $user = User::find($order->user_id);
        $order->cart_data = json_decode(trim($order->cart_data, '"')); 
        return view('order.order', [
            'order' => $order,
            'user' => $user,
        ]);
    }

}
