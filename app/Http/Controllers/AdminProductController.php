<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str; // Tambahkan ini untuk membuat Slug

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin.product.index', compact('products'));
    }

    // Menampilkan halaman form tambah
    public function create()
    {
        $categories = Category::all(); // Tarik data kategori untuk dropdown
        return view('admin.product.create', compact('categories'));
    }

    // Memproses data dari form
    public function store(Request $request)
    {
        // 1. Validasi Ketat (Keamanan berlapis)
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Maksimal 2MB, format gambar murni
        ]);

        // 2. Logika Upload Gambar
        $imagePath = null;
        if ($request->hasFile('image')) {
            // Simpan ke folder storage/app/public/products
            $imagePath = $request->file('image')->store('products', 'public');
        }

        // 3. Simpan ke Database
        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . time(), // Otomatis buat URL unik
            'description' => $request->description,
            'price' => $request->price,
            'image_path' => $imagePath,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('admin.produk.index')->with('success', 'Produk baru berhasil ditambahkan!');
    }

    // Menampilkan halaman edit
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.product.edit', compact('product', 'categories'));
    }

    // Memproses update data
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = $product->image_path; // Ambil path gambar lama sebagai default

        // Jika user mengunggah gambar baru
        if ($request->hasFile('image')) {
            // 1. Hapus gambar lama dari hard drive server (jika ada)
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            // 2. Simpan gambar baru
            $imagePath = $request->file('image')->store('products', 'public');
        }

        // Update database
        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . time(), // Perbarui slug jika nama berubah
            'description' => $request->description,
            'price' => $request->price,
            'image_path' => $imagePath,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    // Memproses penghapusan data
    public function destroy(Product $product)
    {
        // 1. Hapus gambar fisik dari hard drive terlebih dahulu
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        
        // 2. Baru hapus datanya dari database
        $product->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk beserta fotonya berhasil dihapus secara permanen!');
    }
}