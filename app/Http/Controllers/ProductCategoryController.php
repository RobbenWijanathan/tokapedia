<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use App\Support\StoreId;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductCategoryController extends Controller
{
    public function index()
    {
        $categories = ProductCategory::orderBy('id')->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['name' => 'required|string|max:255']);
        DB::transaction(function () use ($validated) {
            ProductCategory::create([...$validated, 'id' => StoreId::next(ProductCategory::class, 'CA')]);
        }, 3);

        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate(['name' => 'required|string|max:255']);
        ProductCategory::findOrFail($id)->update($validated);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }
}
