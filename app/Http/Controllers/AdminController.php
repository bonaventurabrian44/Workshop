<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Category;

class AdminController extends Controller
{
    public function index()
    {
        $produk = Produk::with(['images', 'categories'])->get();
        $categories = Category::all();

        return view('admin', compact('produk', 'categories'));
    }
}
