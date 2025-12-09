<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryProductController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar produk DALAM sebuah kategori.
     */
    public function index(Category $category)
    {
        $products = $category->products()->latest()->paginate(10);
        return view('categories.products.index', compact('category', 'products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Category $category)
    {
        return view('categories.products.create', compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|unique:products,name',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        // Create product dari relation -> otomatis set category_id
        $category->products()->create($validated);

        return redirect()->route('categories.products.index', $category->id)
            ->with('success', 'Produk berhasil ditambahkan ke kategori ' . $category->name);
    }
}
