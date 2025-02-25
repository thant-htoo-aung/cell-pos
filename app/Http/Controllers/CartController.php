<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        $arr_data = $request->all();
        $cartModel = new Cart();
        $arr_data['user_id'] = Auth::id();
        $cartItem = $cartModel->checkCartItem($arr_data);
        if ($cartItem) {
            $arr_data['quantity'] = $cartItem->quantity;
            $cartModel->increaseCartItem($arr_data);
        } else {
            $arr_data['quantity'] = 1;
            $cartModel->createCart($arr_data);
        }

        return response()->json(['success' => true]);
    }

    public function removeFromCart(Request $request)
    {
        $arr_data = $request->all();
        $cartModel = new Cart();
        $arr_data['user_id'] = Auth::id();
        $cartItem = $cartModel->checkCartItem($arr_data);
        if ($cartItem) {
            if ($cartItem->quantity > 1) {
                $arr_data['quantity'] = $cartItem->quantity;
                $cartModel->decreaseCartItem($arr_data);
            } else {
                $cartModel->deleteCart($cartItem->user_id, $cartItem->product_id);
            }
        }

        return response()->json(['success' => true]);
    }

    public function getCart()
    {
        $cartModel = new Cart();
        $cartItems = $cartModel->getCartInfoByuserId(Auth::id());
        $productModel = new Product();
        $cart = [];
        $totalMMK = 0;
        $totalTHB = 0;
    
        foreach ($cartItems as $item) {
            $product = $productModel->getInfoByProductId($item->product_id);
            $cart[$item->product_id] = [
                'name' => $item->product_name,
                'qty' => $item->quantity,
                'stock' => $item->stock,
                'price' => $product->product_price,
                'type' => $product->product_type,
                'code' => $product->product_code,
                'brand' => $product->product_brand,
                'model' => $product->product_model,
                'color' => $product->product_color,
                'ram' => $product->product_ram,
                'romm' => $product->product_rom,
                'currency_type' => $product->currency_type,
            ];

            $currency_type = $product->currency_type;
            $product_price = $product->product_price;
            if($currency_type == 0){
                $totalTHB += $item->quantity * $product_price;
            }else{
                $totalMMK += $item->quantity * $product_price;
            }
        }
    
        return response()->json([
            'cart' => $cart,
            'total_mmk' => $totalMMK,
            'total_thb' => $totalTHB
        ]);
    }
}
