<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Category/Index', [
            'category' => Category::orderBy('created_at', 'desc')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:category,name'
        ]);
        
        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) 
        ]);

        return back()->with('message', 'Kategori baru berhasil ditambahkan.');
    }

    // PERBAIKAN: Gunakan $category (tunggal) agar sinkron dengan Route::resource
    public function update(Request $request, Category $category)
    {
        $request->validate([
            // Sekarang $category->id tidak akan kosong lagi
            'name' => 'required|string|max:255|unique:category,name,' . $category->id
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return back()->with('message', 'Kategori berhasil diperbarui.');
    }

    // PERBAIKAN: Gunakan $category (tunggal)
    public function destroy(Category $category)
    {
        if ($category->tickets()->count() > 0) {
            return back()->withErrors(['name' => 'Gagal! Kategori ini masih digunakan oleh beberapa tiket.']);
        }

        $category->delete();
        return back()->with('message', 'Kategori berhasil dihapus.');
    }
}