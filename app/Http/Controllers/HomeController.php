<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partner;   // Wajib dipanggil
use App\Models\Category;  // Wajib dipanggil

class HomeController extends Controller
{
    public function index()
    {
        // Menarik semua data partner dan kategori dari database (Soal 4)
        $partners = Partner::all();
        $categories = Category::all();

        // Melempar data tersebut ke file view 'welcome'
        return view('welcome', compact('partners', 'categories'));
    }

    public function profil()
    {
        return view('profil');
    }

    public function bantuan()
    {
        return view('bantuan');
    }
}