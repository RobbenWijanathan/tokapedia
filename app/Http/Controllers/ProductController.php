<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')->get();

        $lastSearch = $request->session()->get('last_search');

        return view('home', compact('products', 'lastSearch'));
    }

    public function search(Request $request)
    {
        $products = collect();

        if ($request->has('keyword')) {
            $request->validate([
                'keyword' => 'required|string',
            ]);

            $request->session()->put(
                'last_search',
                $request->keyword
            );

            $products = Product::with('category')
                ->where('name', 'like', '%' . $request->keyword . '%')
                ->get();
        }

        return view('products.search', compact('products'));
    }

    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return view('products.show', compact('product'));
    }

    public function manage()
    {
        $products = Product::with('category')->get();

        return view('products.manage', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|integer|min:1',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'required|image',
        ]);

        $validated['id'] = $this->generateId(Product::class, 'PR');

        $validated['image'] = $request->file('image')
            ->store('products', 'public');

        Product::create($validated);

        return redirect()->route('products.manage')
            ->with('success', 'Product created successfully.');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view(
            'products.edit',
            compact('product', 'categories')
        );
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|integer|min:1',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        } else {
            unset($validated['image']);
        }

        $product->update($validated);

        return redirect()->route('products.manage')
            ->with('success', 'Product updated successfully.');
    }
}
