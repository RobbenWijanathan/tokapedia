<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Support\StoreId;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')->orderBy('id')->get();
        $lastSearch = $request->session()->get('last_search');

        return view('home', compact('products', 'lastSearch'));
    }

    public function search(Request $request)
    {
        $products = collect();
        $keyword = null;

        if ($request->has('keyword')) {
            $validated = $request->validate(['keyword' => 'required|string|max:255']);
            $keyword = $validated['keyword'];
            $request->session()->put('last_search', $keyword);
            $products = Product::with('category')->where('name', 'like', '%'.$keyword.'%')
                ->orderBy('id')->get();
        }

        return view('products.search', compact('products', 'keyword'));
    }

    public function show(string $id)
    {
        $product = Product::with('category')->findOrFail($id);

        return view('products.show', compact('product'));
    }

    public function manage()
    {
        $products = Product::with('category')->orderBy('id')->get();

        return view('products.manage', compact('products'));
    }

    public function create()
    {
        $categories = ProductCategory::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);
        $image = $request->file('image')->store('products', 'public');
        $validated['image'] = $image;

        try {
            DB::transaction(function () use ($validated) {
                Product::create([...$validated, 'id' => StoreId::next(Product::class, 'PR')]);
            }, 3);
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($image);
            throw $exception;
        }

        return redirect()->route('products.manage')->with('success', 'Product created successfully.');
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = ProductCategory::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);
        $validated = $this->validateProduct($request, false);
        $oldImage = $product->image;
        $newImage = null;
        unset($validated['image']);

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('products', 'public');
            $validated['image'] = $newImage;
        }

        try {
            DB::transaction(function () use ($id, $validated) {
                Product::lockForUpdate()->findOrFail($id)->update($validated);
            }, 3);
        } catch (Throwable $exception) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }
            throw $exception;
        }

        if ($newImage && str_starts_with($oldImage, 'products/')) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('products.manage')->with('success', 'Product updated successfully.');
    }

    private function validateProduct(Request $request, bool $creating = true): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:10000',
            'price' => 'required|integer|min:1|max:1000000000',
            'stock' => 'required|integer|min:0|max:1000000',
            'category_id' => 'required|exists:categories,id',
            'image' => [$creating ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }
}
