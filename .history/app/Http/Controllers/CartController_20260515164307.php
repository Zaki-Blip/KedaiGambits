<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $cart = Session::get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('keranjang', compact('cart', 'total'));
    }

    public function tambah(Request $request)
    {
        $cart = Session::get('cart', []);

        $id = $request->product_id;
        $name = $request->product_name;
        $product = Product::findOrFail($request->product_id);
        $price = $product->price;
        $name = $product->name;
        $image = $product->image;
        $image = $request->product_image;

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'id' => $id,
                'name' => $name,
                'price' => $price,
                'image' => $image,
                'quantity' => 1
            ];
        }

        Session::put('cart', $cart);

        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function update(Request $request)
    {
        $cart = Session::get('cart', []);
        $id = $request->product_id;
        $action = $request->action;

        if (isset($cart[$id])) {
            if ($action == 'tambah') {
                $cart[$id]['quantity']++;
            } elseif ($action == 'kurang') {
                $cart[$id]['quantity']--;
                if ($cart[$id]['quantity'] <= 0) {
                    unset($cart[$id]);
                }
            } elseif ($action == 'hapus') {
                unset($cart[$id]);
            }
        }

        Session::put('cart', $cart);

        return redirect()->route('keranjang');
    }
}
