<?php

namespace App\Http\Controllers;

use App\Models\Cart;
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
        $cart = [];
    
        foreach ($cartItems as $item) {
            $cart[$item->product_id] = [
                'name' => $item->product_name,
                'qty' => $item->quantity,
                'stock' => $item->stock,
            ];
        }

        return response()->json(['cart' => $cart]);
    }
}
