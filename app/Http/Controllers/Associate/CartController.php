<?php

namespace App\Http\Controllers\Associate;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('associate_cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                $price = $product->getPriceForUserType('associate');
                $subtotal = $price * $item['quantity'];
                $total += $subtotal;

                $items[] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                    'image' => $product->image,
                    'stock' => $product->stock->quantity ?? 0
                ];
            }
        }

        return view('associate.cart', compact('items', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::find($request->product_id);

        if ($product->stock->quantity < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock!'
            ], 400);
        }

        $cart = Session::get('associate_cart', []);

        if (isset($cart[$request->product_id])) {
            $cart[$request->product_id]['quantity'] += $request->quantity;
        } else {
            $cart[$request->product_id] = ['quantity' => $request->quantity];
        }

        Session::put('associate_cart', $cart);

        $count = array_sum(array_column($cart, 'quantity'));

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart!',
            'cart_count' => $count
        ]);
    }

    public function getCount()
    {
        $cart = Session::get('associate_cart', []);
        $count = array_sum(array_column($cart, 'quantity'));
        return response()->json(['count' => $count]);
    }

    public function remove($id)
    {
        $cart = Session::get('associate_cart', []);
        unset($cart[$id]);
        Session::put('associate_cart', $cart);
        return response()->json(['success' => true]);
    }

    public function update(Request $request, $id)
    {
        $cart = Session::get('associate_cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $request->quantity;
            Session::put('associate_cart', $cart);
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false], 404);
    }

    public function clear()
    {
        Session::forget('associate_cart');
        return response()->json(['success' => true]);
    }
}
