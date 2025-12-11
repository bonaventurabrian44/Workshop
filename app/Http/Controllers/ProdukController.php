<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Produk;
use App\Models\ProductImage;
use App\Models\Category;

class ProdukController extends Controller
{
    /* 1. LIST PRODUK (ADMIN PAGE) */
    public function index()
    {
        $produk = Produk::with('images', 'categories')->get();
        $categories = Category::all();

        return view('admin', compact('produk', 'categories'));
    }


    /* 2. HALAMAN PRODUK PUBLIC */
    public function showProductPage(Request $request)
    {
        $query = Produk::query();

        // Filter Produk berdasarkan Kategori
        if ($request->kategori) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('nama', $request->kategori);
            });
        }

        $produk = $query->get();
        $categories = Category::all();

        return view('product', compact('produk', 'categories'));
    }



    /* 3. DETAIL PRODUK */
    public function showDetail($id)
    {
        $produk = Produk::with('images')->where('id_produk', $id)->firstOrFail();
        return view('productdetail', compact('produk'));
    }

    /* 4. STORE PRODUK BARU */
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'kategori' => 'required',
            'harga' => 'required|numeric',
            'jenis_kayu' => 'required',
            'deskripsi' => 'required',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:4096'
        ]);

        // Insert produk dulu
        $productId = DB::table('tblproduk')->insertGetId([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'jenis_kayu' => $request->jenis_kayu,
            'deskripsi' => $request->deskripsi,
            'gambar' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Simpan kategori ke pivot
        if ($request->kategori) {
            foreach ($request->kategori as $catId) {
                DB::table('category_product')->insert([
                    'product_id' => $productId,
                    'category_id' => intval($catId)
                ]);
            }
        }

        $gambarUtama = null;

        // Upload gambar multiple
        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $i => $file) {

                $path = $file->store('produk', 'public');
                $imagePath = 'storage/' . $path;

                ProductImage::create([
                    'product_id' => $productId,
                    'image_path' => $imagePath
                ]);

                if ($i === 0) {  
                    $gambarUtama = $imagePath;
                }
            }
        }

        // Update gambar utama
        DB::table('tblproduk')
            ->where('id_produk', $productId)
            ->update(['gambar' => $gambarUtama]);

        return redirect()->route('admin.page')->with('success', 'Produk berhasil ditambahkan!');
    }

    /* 5. UPDATE PRODUK */
    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'nama_produk' => 'required',
            'kategori' => 'required',
            'harga' => 'required|numeric',
            'jenis_kayu' => 'required',
            'deskripsi' => 'required',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:4096'
        ]);

        // 🔹 Update data produk
        $produk->update([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'jenis_kayu' => $request->jenis_kayu,
            'deskripsi' => $request->deskripsi,
        ]);

        // Hapus kategori lama
        DB::table('category_product')->where('product_id', $id)->delete();

        // Simpan kategori baru
        if ($request->kategori) {
            foreach ($request->kategori as $catId) {
                DB::table('category_product')->insert([
                    'product_id' => $id,
                    'category_id' => intval($catId)
                ]);
            }
        }

        /* 1. HAPUS GAMBAR YANG DITANDAI USER (deleted_images) */
        if ($request->deleted_images) 
        {
            $ids = json_decode($request->deleted_images);

            foreach ($ids as $imgId) {

                $img = ProductImage::find($imgId);

                if ($img) {

                    // Jika gambar utama → kosongkan sementara, nanti diisi ulang
                    if ($produk->gambar === $img->image_path) {
                        $produk->gambar = null;
                        $produk->save();
                    }

                    $img->delete();
                }
            }
        }

        /* 2. UPLOAD GAMBAR BARU */
        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $file) {

                $path = $file->store('produk', 'public');
                $imagePath = 'storage/' . $path;

                ProductImage::create([
                    'product_id' => $produk->id_produk,
                    'image_path' => $imagePath
                ]);

                // Jika gambar utama kosong → set gambar baru
                if ($produk->gambar === null) {
                    $produk->gambar = $imagePath;
                    $produk->save();
                }
            }
        }

        /* 3. JIKA MASIH TIDAK ADA GAMBAR UTAMA → AMBIL DARI DATABASE */
        if ($produk->gambar === null) {
            $firstImg = ProductImage::where('product_id', $produk->id_produk)->first();
            $produk->gambar = $firstImg ? $firstImg->image_path : null;
            $produk->save();
        }

        return redirect()->route('admin.page')->with('success', 'Produk berhasil diperbarui!');
    }


    /* 6. HAPUS PRODUK */
    public function delete($id)
    {
        ProductImage::where('product_id', $id)->delete();
        Produk::where('id_produk', $id)->delete();

        return redirect()->route('admin.page')->with('success', 'Produk berhasil dihapus!');
    }

    /* 7. DELETE GAMBAR INDIVIDU (AJAX) */
    public function deleteImage($imageId)
    {
        $image = ProductImage::find($imageId);

        if (!$image) {
            return response()->json(['success' => false]);
        }

        $productId = $image->product_id;

        // Hapus gambar dari DB
        $image->delete();

        // Cek apakah gambar utama
        $produk = Produk::find($productId);

        if ($produk && $produk->gambar === $image->image_path) {

            $nextImage = ProductImage::where('product_id', $productId)->first();

            $produk->gambar = $nextImage ? $nextImage->image_path : null;
            $produk->save();
        }

        return response()->json(['success' => true]);
    }

    public function edit($id)
    {
        $produk = Produk::with('images', 'categories')->where('id_produk', $id)->firstOrFail();
        $categories = Category::all();

        // kategori dipilih
        $selectedCategories = $produk->categories->pluck('id')->toArray();

        return view('admin-edit', compact('produk', 'categories', 'selectedCategories'));
    }

}
