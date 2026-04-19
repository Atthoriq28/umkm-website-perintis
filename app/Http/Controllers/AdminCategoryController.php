<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    // Menampilkan daftar kategori
    public function index()
    {
        // Hitung juga jumlah produk di setiap kategori dengan withCount
        $categories = Category::withCount('products')->latest()->get();
        return view('admin.category.index', compact('categories'));
    }

    // Menyimpan kategori baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name'
        ], [
            'name.unique' => 'Nama kategori ini sudah ada!' // Pesan error kustom
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    // Memperbarui kategori
    public function update(Request $request, Category $category)
    {
        $request->validate([
            // Mengabaikan pengecekan unik untuk nama kategori yang sedang diedit itu sendiri
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    // Menghapus kategori
    public function destroy(Category $category)
    {
        // Peringatan: Kita harus memastikan tidak ada produk yang masih menggunakan kategori ini sebelum dihapus
        if ($category->products()->count() > 0) {
            return redirect()->route('admin.kategori.index')->with('error', 'Kategori tidak bisa dihapus karena masih berisi produk! Hapus atau pindahkan produknya terlebih dahulu.');
        }

        $category->delete();
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus!');
    }
}