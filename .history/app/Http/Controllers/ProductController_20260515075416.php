<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function detail($id)
    {
        // Cek login manual
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $product = Product::findOrFail($id);
        return view('detail', compact('product'));
    }
}
