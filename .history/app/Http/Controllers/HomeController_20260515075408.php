<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        // Cek login manual
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $products = Product::all();
        return view('home', compact('products'));
    }
}
