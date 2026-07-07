<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;
use Illuminate\Support\Facades\Storage; // Wajib dipanggil untuk mengelola file

class PartnerController extends Controller
{
    /**
     * Menampilkan daftar data (Read) & Filter Pencarian (Soal 3)
     */
    public function index(Request $request)
    {
        $query = Partner::query();

        if ($request->has('search')) {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }

        $partners = $query->get();
        return view('admin.partners.index', compact('partners'));
    }

    /**
     * Menampilkan form tambah (Create)
     */
    public function create()
    {
        return view('admin.partners.create');
    }

    /**
     * Menyimpan data dan foto ke server (Store)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo_url' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Memastikan file berupa gambar max 2MB
        ]);

        // Menyimpan file gambar ke folder public/storage/partners
        $path = $request->file('logo_url')->store('partners', 'public');

        Partner::create([
            'name' => $request->name,
            'logo_url' => $path,
        ]);

        return redirect()->route('partners.index')->with('success', 'Partner berhasil ditambahkan');
    }

    /**
     * Menampilkan form edit (Edit)
     */
    public function edit(string $id)
    {
        $partner = Partner::findOrFail($id);
        return view('admin.partners.edit', compact('partner'));
    }

    /**
     * Memperbarui data dan mengganti foto lama jika ada (Update)
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo_url' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $partner = Partner::findOrFail($id);
        $data = ['name' => $request->name];

        // Jika user mengunggah logo baru
        if ($request->hasFile('logo_url')) {
            // Hapus logo lama dari server
            if ($partner->logo_url && Storage::disk('public')->exists($partner->logo_url)) {
                Storage::disk('public')->delete($partner->logo_url);
            }
            // Simpan logo baru
            $data['logo_url'] = $request->file('logo_url')->store('partners', 'public');
        }

        $partner->update($data);

        return redirect()->route('partners.index')->with('success', 'Partner berhasil diperbarui');
    }

    /**
     * Menghapus data dan foto dari server (Delete)
     */
    public function destroy(string $id)
    {
        $partner = Partner::findOrFail($id);
        
        // Hapus file fisik gambar sebelum menghapus data dari database
        if ($partner->logo_url && Storage::disk('public')->exists($partner->logo_url)) {
            Storage::disk('public')->delete($partner->logo_url);
        }
        
        $partner->delete();

        return redirect()->route('partners.index')->with('success', 'Partner berhasil dihapus');
    }
}