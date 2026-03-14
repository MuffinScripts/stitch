<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;
use Carbon\Carbon;
use App\Models\Product;

class InventoryController extends Controller
{
    public function create()
    {
        $products = Product::all();
        return view('inventory.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
            'total_price' => 'required|numeric',
            'quantity' => $request->category === 'Fabric' ? 'required|numeric|min:0' : 'required|integer|min:0',
            'product_name' => in_array($request->category, ['Watch', 'Perfume', 'Fabric','Cosmetic']) ? 'required|string' : 'nullable|string',
        ]);

       

        $data = $request->all();
        $data['branch_id'] = auth()->id();

        Inventory::create($data);

        return redirect()->back()->with('success', 'Inventory added successfully.');
    }

    public function index(Request $request)
    {
        $branchId = auth()->id();

        $startDate = $request->start_date ?? now()->toDateString();
        $endDate = $request->end_date ?? now()->toDateString();

            $categories = ['Watch', 'Perfume', 'Buttons','Fabric','Cosmetic'];

        $inventories = Inventory::where('branch_id', $branchId)
            ->orderBy('entry_date', 'desc')
            ->get();

        $customPurchases = Inventory::selectRaw('category, product_name, SUM(quantity) as total_qty, SUM(total_price) as total_price')
            ->where('branch_id', $branchId)
            ->whereBetween('entry_date', [$startDate, $endDate])
            ->whereIn('category', $categories)
    ->groupBy('category', 'product_name')
            ->get();
        foreach ($categories as $cat) {
            if (!isset($customPurchases[$cat])) {
                $customPurchases[$cat] = (object)[
                    'total_qty' => 0,
                    'total_price' => 0
                ];
            }
        }

        return view('inventory.index', compact('inventories', 'customPurchases', 'categories', 'request'));
    }

    public function edit(Inventory $inventory)
    {
        if ($inventory->branch_id !== auth()->id()) {
            abort(403);
        }

        return view('inventory.edit', compact('inventory'));
    }

    public function update(Request $request, Inventory $inventory)
{
    // ✅ restrict access
    if ($inventory->branch_id !== auth()->id()) {
        abort(403);
    }

    $request->validate([
        'category'     => 'required|string',
        'quantity'     => 'required|numeric|min:0',
        'total_price'  => 'required|numeric|min:0',
        'entry_date'   => 'required|date',
        'product_name' => 'nullable|string',
    ]);

    $inventory->update([
        'category'     => $request->category,
        'quantity'     => $request->quantity,
        'total_price'  => $request->total_price,
        'entry_date'   => $request->entry_date,
        'product_name' => $request->product_name,
    ]);

    return redirect()->route('inventory.index')->with('success', 'Inventory updated successfully!');
}


    public function destroy(Inventory $inventory)
    {
        if ($inventory->branch_id !== auth()->id()) {
            abort(403);
        }

        $inventory->delete();

        return redirect(route('inventory.index'))->with('success', 'Inventory deleted successfully!');
    }
}
