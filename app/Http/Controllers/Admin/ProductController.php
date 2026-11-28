<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index() { return view('admin.products.index', ['products' => Product::orderBy('sort_order')->get()]); }
    public function create() { return view('admin.products.form', ['product' => new Product]); }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['image'] = $this->imagePath($request);
        $data['is_active'] = $request->boolean('is_active');
        Product::create($data);
        return redirect()->route('admin.products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product) { return view('admin.products.form', compact('product')); }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request, $product);
        $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        $data['image'] = $this->imagePath($request) ?: $product->image;
        $data['is_active'] = $request->boolean('is_active');
        $product->update($data);
        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }

    private function validated(Request $request, ?Product $product = null)
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'flavour' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:1500'],
            'range_type' => ['required', 'string', 'max:100'],
            'trade_note' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }

    private function imagePath(Request $request)
    {
        if (! $request->hasFile('image_file')) return null;
        return 'storage/'.$request->file('image_file')->store('products', 'public');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null)
    {
        $base = Str::slug($name); $slug = $base; $number = 2;
        while (Product::where('slug', $slug)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$number++;
        }
        return $slug;
    }
}
