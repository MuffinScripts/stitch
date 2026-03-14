<?php

namespace App\Http\Controllers;

use App\Models\SaleInventory;
use App\Models\Inventory;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Product; // Make sure to import the Product model

class SaleInventoryController extends Controller
{
    // Show all sales with optional date filter
    public function index(Request $request)
    {
        $branchId = auth()->id(); // ✅ get current user's branch ID

        // ✅ filter sales by branch
        $inventories = saleInventory::where('branch_id', $branchId)
            ->orderBy('sale_date', 'desc')
            ->get();

        $startDate = $request->start_date ?? now()->toDateString();
        $endDate = $request->end_date ?? now()->toDateString();

        $categories = ['Watch', 'Perfume', 'Buttons','Fabric','Cosmetic'];

        // ✅ filter summary by branch
        $customPurchases = saleInventory::selectRaw('category, product_name, SUM(quantity) as total_qty, SUM(total_price) as total_price')
            ->where('branch_id', $branchId)
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->whereIn('category', $categories)
            ->groupBy('category','product_name')
            ->get()
            ->keyBy('category');

        foreach ($categories as $cat) {
            if (!isset($customPurchases[$cat])) {
                $customPurchases[$cat] = (object)[
                    'total_qty' => 0,
                    'total_price' => 0
                ];
            }
        }

        return view('sale_inventory.index', compact('inventories', 'customPurchases', 'categories', 'request'));
    }

    // Show create form
    public function create()
    {
        $branchId = auth()->id(); // ✅ get current user's branch ID

        $products = Product::whereIn('category', ['Watch', 'Perfume','Fabric','Button','Cosmetic'])->get(); // Assuming 'Product' model exists


  // Get total purchased quantities (group by category and product name)
  $purchases = Inventory::where('branch_id', $branchId)
  ->select('category', 'product_name', DB::raw('SUM(quantity) as total_qty'))
  ->groupBy('category', 'product_name')
  ->get();

// Get total sold quantities (group by category and product name)
$sales = SaleInventory::where('branch_id', $branchId)
  ->select('category', 'product_name', DB::raw('SUM(quantity) as sold_qty'))
  ->groupBy('category', 'product_name')
  ->get();

// Create a lookup for sales
$salesMap = [];
foreach ($sales as $sale) {
  $key = $sale->category . '||' . ($sale->product_name ?? ''); // Empty for category-only sales
  $salesMap[$key] = $sale->sold_qty;
}

// Calculate remaining stock
$stocks = [];
foreach ($purchases as $purchase) {
  $key = $purchase->category . '||' . ($purchase->product_name ?? '');
  $soldQty = $salesMap[$key] ?? 0;
  $remaining = $purchase->total_qty - $soldQty;

  if ($remaining > 0) {
      $stocks[$key] = $remaining;
  }
}

return view('sale_inventory.create', compact('products', 'stocks'));
}




public function store(Request $request)
{
    $validated = $request->validate([
        'sales' => 'required|array|min:1',
        'sales.*.category' => 'required|in:Watch,Perfume,Button,Fabric,Cosmetic',
        'sales.*.product_name' => 'nullable|string|max:255',
        'sales.*.quantity' => 'required|numeric|min:0.01',
        'sales.*.total_price' => 'required|numeric|min:0',
        'sales.*.sale_date' => 'required|date',
    ]);

    $branchId = auth()->id();

    foreach ($validated['sales'] as $sale) {
        // Normalize missing product_name key
        $sale['product_name'] = $sale['product_name'] ?? null;

        // For non-product categories (like Button), force product_name null
        if (!in_array($sale['category'], ['Watch', 'Perfume', 'Fabric','Cosmetic'])) {
            $sale['product_name'] = null;
        }

        // Attach branch ID
        $sale['branch_id'] = $branchId;

        // Create sale record
        SaleInventory::create($sale);


    }

    return redirect()->route('sale_inventory.create')->with('success', 'Sales added successfully!');
}

    public function edit(saleInventory $sale_inventory)
    {
        // ✅ restrict access
        if ($sale_inventory->branch_id !== auth()->id()) {
            abort(403);
        }

        return view('sale_inventory.edit', compact('sale_inventory'));
    }

    public function update(Request $request, SaleInventory $sale_inventory)
    {
        // ✅ restrict access
        if ($sale_inventory->branch_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'category' => 'required',
            'quantity' => 'required|numeric',
            'total_price' => 'required|numeric',
            'sale_date' => 'required|date',
        ]);

        $sale_inventory->update([
            'category' => $request->category,
            'quantity' => $request->quantity,
            'total_price' => $request->total_price,
            'sale_date' => $request->sale_date,
        ]);

        return redirect()->route('sale_inventory.index')->with('success', 'Sale inventory updated successfully.');
    }

    public function destroy(SaleInventory $sale_inventory)
    {
        // ✅ restrict access
        if ($sale_inventory->branch_id !== auth()->id()) {
            abort(403);
        }

        $sale_inventory->delete();

        return redirect(route('sale_inventory.index'))->with('success', 'Sale deleted successfully!');
    }
}