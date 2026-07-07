<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category; 

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar data (Read) & Filter Pencarian (Soal 3)
     */
    public function index(Request $request)
    {
        $query = Category::query();

        // Logika pencarian Eloquent LIKE sesuai instruksi UTS
        if ($request->has('search')) {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }

        $categories = $query->get();
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Menampilkan form untuk menambah data (Create)
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Menyimpan data baru ke database (Store)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create($request->all());

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * Menampilkan detail data spesifik (opsional)
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Menampilkan form untuk mengedit data (Edit)
     */
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Memperbarui data di database (Update)
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = Category::findOrFail($id);
        $category->update($request->all());

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui');
    }

    /**
     * Menghapus data dari database (Delete)
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus');
    }
}