<?php

namespace App\Http\Controllers;
use App\Models\Category;

use App\Models\Produk;

class HomeController extends Controller
{
    public function index()
    {
        // ambil 4 produk terakhir
        $produk = Produk::latest()->take(8)->get();
        $categories = Category::all();

        // lempar ke view index.blade
        return view('index', compact('produk', 'categories'));

        // $produk = Produk::with('categories')->get(); // semua produk
        // return view("index", compact("produk"));

        // 4 produk terbaru untuk ditampilkan di bagian "Top New Products"
        // $newProducts = Produk::latest()->take(4)->get();

        // // Semua produk untuk halaman PRODUCT (yang berada di index.blade via @include)
        // $allProducts = Produk::with('categories')->get();

        // // Semua kategori
        // $categories = Category::all();

        // return view('index', [
        //     // 'newProducts' => $newProducts,
        //     'produk' => $allProducts,
        //     'categories' => $categories
        // ]);

        

    }

    // public function index()
    // {
    //     // 4 produk terbaru GLOBAL
    //     $latestAll = Produk::latest()->take(4)->get();

    //     // Ambil semua kategori
    //     $categories = Category::all();

    //     // Array penampung 4 produk terbaru per kategori
    //     $latestByCategory = [];

    //     foreach ($categories as $cat) {
    //         $latestByCategory[$cat->nama] = Produk::whereJsonContains('kategori', $cat->nama)
    //             ->latest()
    //             ->take(4)
    //             ->get();
    //     }

    //     return view('index', [
    //         'latestAll' => $latestAll,
    //         'latestByCategory' => $latestByCategory,
    //         'categories' => $categories
    //     ]);
    // }

}


