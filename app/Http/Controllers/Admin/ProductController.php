<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view('admin.products.index', ['products' => Product::orderBy('sort')->get()]);
    }

    public function create()
    {
        return view('admin.products.form', ['product' => new Product(['status' => 'live', 'is_active' => true, 'color1' => '#7c5cff', 'color2' => '#22d3ee', 'sort' => Product::max('sort') + 1])]);
    }

    public function store(Request $request)
    {
        Product::create($this->data($request));
        return redirect()->route('admin.products.index')->with('ok', 'Product created.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->data($request));
        return redirect()->route('admin.products.index')->with('ok', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('ok', 'Product deleted.');
    }

    private function data(Request $request): array
    {
        $d = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:190'],
            'description' => ['nullable', 'string', 'max:1000'],
            'features' => ['nullable', 'string', 'max:2000'],
            'url' => ['nullable', 'url', 'max:255'],
            'status' => ['required', 'in:live,soon'],
            'logo_letter' => ['required', 'string', 'max:2'],
            'color1' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'color2' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'sort' => ['nullable', 'integer', 'min:0'],
        ]);
        $d['features'] = array_values(array_filter(array_map('trim', preg_split('/\R/', $d['features'] ?? ''))));
        $d['sort'] = $d['sort'] ?? 0;
        $d['is_active'] = $request->boolean('is_active');
        return $d;
    }
}
