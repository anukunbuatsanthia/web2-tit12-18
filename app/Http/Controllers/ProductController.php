<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view('products.index', compact('products'));
    }

    public function create()
    {

        return view('products.create');
    }

    public function store(Request $request)
    {
        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'desc' => $request->desc,
            'image' => $request->image,
        ]);

        return redirect()->route('products.index');
    }

    public function edit(Product $products): View
    {
        return view('products.edit', compact('products'));
    }

    public function update(Request $request, Product $products): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required',
            'desc' => 'required',
            'price' => 'required|numeric',
            'image' => ['required', 'url:http,https', 'max:2048'],
        ]);

        $products->update($validated);

        return redirect()->route('products.index');
    }

    public function destroy(Product $products): RedirectResponse
    {
        $products->delete();

        return redirect()->route('products.index');
    }
}
