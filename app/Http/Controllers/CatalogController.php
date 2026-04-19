<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\UmkmProfile; // WAJIB DITAMBAHKAN
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index()
    {
        // 1. Ambil data profil UMKM pertama (karena ini web single-tenant untuk 1 UMKM)
        // Gunakan first() atau sediakan data dummy (karena kita belum buat seeder profil)
        $profile = UmkmProfile::first(); 

        // 2. Ambil produk beserta kategorinya (Eager Loading)
        $products = Product::with('category')->where('is_active', true)->get();

        // 3. Kirim KEDUA data tersebut ke View
        return view('katalog', compact('products', 'profile'));
    }
}