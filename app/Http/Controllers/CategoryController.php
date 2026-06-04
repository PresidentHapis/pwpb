<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category; // <-- [1] Panggil Kepala Gudang
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
   public function index()
{
    $categories = Category::where('user_id', Auth::id())->get();
    return view('dashboard', compact('categories'));
}

    public function create()
    {
        return view('category_create'); // Mengarahkan ke file view form
    }

   public function store(Request $request)
{
    $request->validate([
        'name' => 'required|min:3|unique:categories,name',
        'slug' => 'required|unique:categories,slug'
    ]);

    Category::create([
        'name' => $request->name,
        'slug' => $request->slug,
        'user_id' => Auth::id() // Tandai pemiliknya!
    ]);

    return redirect('/dashboard')->with('success', 'Kategori Berhasil Disimpan!');
}

    public function edit(Category $category)
    {
        // Melempar data kategori yang ditemukan ke halaman tampilan
        return view('category_edit', compact('category'));
    }
    // 2. Fungsi Memproses Perubahan Data (UPDATE)
    public function update(Request $request, Category $category)
    {
        // A. Periksa kelengkapan isi form (Sama seperti Pertemuan 5)
        $request->validate([
            'name' => 'required',
            'slug' => 'required'
        ]);
        // B. Eloquent ORM: Ubah datanya di database
        $category->update([
            'name' => $request->name,
            'slug' => $request->slug
        ]);
        // C. Tendang kembali ke dashboard dengan membawa pesan sukses
        return redirect('/dashboard')->with('success', 'Data Kategori berhasil diperbarui!');
    }

    // 3. Fungsi Memproses Penghapusan Data (DELETE)
    public function destroy(Category $category)
    {
        // Eloquent ORM: Hancurkan datanya dari database
        $category->delete();
        // Tendang kembali ke dashboard dengan membawa pesan sukses
        return redirect('/dashboard')->with('success', 'Data Kategori berhasil dihapus
permanen!');
    }
}
