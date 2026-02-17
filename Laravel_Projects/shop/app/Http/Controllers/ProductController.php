<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }

    /**
     * Show product search form.
     */
    public function search()
    {
        $products = collect();
        return view('product.search', compact('products'));
    }

    /**
     * Handle product search POST.
     */
    public function searchPost(Request $request)
    {
        $request->validate([
            'price_min' => 'nullable|numeric',
            'price_max' => 'nullable|numeric',
            'size' => 'nullable|string'
        ]);

        $query = Product::query();

        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->input('price_min'));
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->input('price_max'));
        }
        if ($request->filled('size')) {
            $query->where('size', $request->input('size'));
        }

        $products = $query->get();

        return view('product.search', compact('products'));
    }
}
