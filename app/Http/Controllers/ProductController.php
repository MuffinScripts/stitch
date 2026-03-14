<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // ✅ Show only current user's products
    public function index(Request $request)
    {
        $category = $request->query('category');

        $products = Product::where('branch_id', auth()->id()) // user id = branch id
            ->when($category, function ($query) use ($category) {
                return $query->where('category', $category);
            })
            ->get();

        $categories = Product::where('branch_id', auth()->id())
            ->select('category')
            ->distinct()
            ->pluck('category');

        return view('products.index', compact('products', 'categories', 'category'));
    }

    // ✅ Create form
    public function create()
    {
        return view('products.create');
    }
    
    // ✅ Store with branch_id = current user id
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'category' => 'required|string|max:255',
        ]);

        Product::create([
            'branch_id' => auth()->id(), // branch = user id
            'name'      => $request->name,
            'category'  => $request->category,
        ]);

        return redirect()->back()->with('success', 'Product added!');
    }

    // ✅ Edit only own branch product
    public function edit($id)
    {
        $product = Product::where('branch_id', auth()->id())
            ->findOrFail($id);

        $categories = Product::where('branch_id', auth()->id())
    ->whereNotNull('category')
    ->distinct()
    ->pluck('category')
    ->sort()
    ->values()
    ->toArray();
;

        return view('products.edit', compact('product', 'categories'));
    }

    // ✅ Update only own branch product
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'category' => 'required|string|max:255',
        ]);

        $product = Product::where('branch_id', auth()->id())
            ->findOrFail($id);

        $product->update([
            'name'     => $request->name,
            'category' => $request->category,
        ]);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    // ✅ Delete only own branch product
    public function destroy($id)
    {
        $product = Product::where('branch_id', auth()->id())
            ->findOrFail($id);

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
