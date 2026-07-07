<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index() 
    { 
        return view('katalog'); 
    }

    // Mengubah fungsi show agar menerima parameter event
    public function show(Event $event) 
    { 
        // Mengambil daftar kategori untuk keperluan menu navigasi/footer
        $categories = Category::all();
        
        // Me-render view dengan membawa data kategori dan spesifik acara
        return view('event-detail', compact('categories', 'event')); 
    }

    public function checkout() 
    { 
        return view('checkout'); 
    }

    public function categories() 
    { 
        return view('categories'); 
    }
}