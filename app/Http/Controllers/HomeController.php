<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $products = Product::orderBy('quality', 'desc')
            ->orderBy('price', 'desc')
            ->get();

        return view('home', compact('products'));
    }
}
