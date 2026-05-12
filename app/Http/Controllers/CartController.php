<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = [];
        if (Auth::check()) {
            $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        }
        return view('frontend.cart', compact('cartItems'));
    }

    public function add(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please login first'
            ]);
        }

        $productId = $request->product_id;
        $quantity = $request->quantity ?? 1;

        $cartItem = Cart::where('user_id', Auth::id())
                        ->where('product_id', $productId)
                        ->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $productId,
                'quantity' => $quantity
            ]);
        }

        $count = Cart::where('user_id', Auth::id())->count();

        return response()->json([
            'status' => 'success',
            'message' => 'Item added to cart',
            'cart_count' => $count
        ]);
    }

    public function update(Request $request)
    {
        $cartItem = Cart::where('user_id', Auth::id())->where('id', $request->cart_id)->first();
        if ($cartItem) {
            $cartItem->quantity = $request->quantity;
            $cartItem->save();
            
            $subtotal = $cartItem->quantity * $cartItem->product->price;
            $total = Cart::where('user_id', Auth::id())->with('product')->get()->sum(function($item) {
                return $item->quantity * $item->product->price;
            });

            return response()->json([
                'status' => 'success',
                'subtotal' => number_format($subtotal, 2),
                'total' => number_format($total, 2)
            ]);
        }
        return response()->json(['status' => 'error']);
    }

    public function remove(Request $request)
    {
        $cartItem = Cart::where('user_id', Auth::id())->where('id', $request->cart_id)->first();
        if ($cartItem) {
            $cartItem->delete();
            $count = Cart::where('user_id', Auth::id())->count();
            $total = Cart::where('user_id', Auth::id())->with('product')->get()->sum(function($item) {
                return $item->quantity * $item->product->price;
            });

            return response()->json([
                'status' => 'success',
                'cart_count' => $count,
                'total' => number_format($total, 2)
            ]);
        }
        return response()->json(['status' => 'error']);
    }
}