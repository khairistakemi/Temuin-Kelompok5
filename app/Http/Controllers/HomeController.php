<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Report;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 1. Query dasar: hanya laporan aktif + eager loading category & user
        $query = Report::active()->with(['category', 'user']);

        // 2. Search: bungkus orWhere dalam closure agar tidak merusak filter lain
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // 3. Filter Kategori (hanya diterapkan jika diisi)
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 4. Filter Jenis Laporan: hilang/ditemukan (hanya diterapkan jika diisi)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // 5. Urutkan terbaru & Pagination 9 item per halaman dengan mempertahankan query string
        $reports = $query->latest()->paginate(9)->withQueryString();

        // 6. Ambil semua kategori dari tabel categories untuk dropdown
        $categories = Category::all();

        return view('home', compact('reports', 'categories'));
    }
}