<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\SaleInventory;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $branchId = auth()->id(); // user id is treated as branch_id
    
        // Get date filters from request (or show all by default)
        $start = $request->start_date;
        $end = $request->end_date;
    
        $inventoryQuery = Inventory::where('branch_id', $branchId);
        $salesQuery = SaleInventory::where('branch_id', $branchId);
    
        if ($start && $end) {
            $inventoryQuery->whereBetween('entry_date', [$start, $end]);
            $salesQuery->whereBetween('sale_date', [$start, $end]);
        }
    
        $inventory = $inventoryQuery->get();
        $sales = $salesQuery->get();
    
        $categories = $inventory->pluck('category')
                        ->merge($sales->pluck('category'))
                            ->map(fn($c) => trim($c))   // ✅ trim spaces
                        ->unique()
                        ->values();
    
        $products = [];
    
        foreach ($categories as $category) {
            $invProducts = $inventory->where('category', $category);
            $saleProducts = $sales->where('category', $category);
    
            $allProductNames = $invProducts->pluck('product_name')
                ->merge($saleProducts->pluck('product_name'))
                ->unique();
    
            foreach ($allProductNames as $productName) {
                $purchasedQty = $invProducts->where('product_name', $productName)->sum('quantity');
                $soldQty = $saleProducts->where('product_name', $productName)->sum('quantity');
                $remainingQty = $purchasedQty - $soldQty;
            
                $investment = $invProducts->where('product_name', $productName)->sum('total_price');
                $salesRevenue = $saleProducts->where('product_name', $productName)->sum('total_price');
            
                $perUnitPrice = $purchasedQty > 0 ? $investment / $purchasedQty : 0;
                $remainingAmount = round($perUnitPrice * $remainingQty, 2);
            
                // ✅ Profit Formula (per product)
                $profit = 0;
                if ($purchasedQty > 0 && $soldQty > 0) {
                    $costPerPiece = $investment / $purchasedQty;
                    $salePricePerPiece = $salesRevenue / $soldQty;
                    $profitPerPiece = $salePricePerPiece - $costPerPiece;
                    $profit = $profitPerPiece * $soldQty;
                }
            
                $products[] = [
                    'category' => $category,
                    'product_name' => $productName,
                    'purchased' => $purchasedQty,
                    'sold' => $soldQty,
                    'remaining' => $remainingQty,
                    'investment' => round($investment, 2),
                    'salesRevenue' => round($salesRevenue, 2),
                    'remainingAmount' => $remainingAmount,
                    'profit' => round($profit, 2), // ✅ Added Profit
                ];
            }
        }
    
        // ✅ Category Summary (SUM of product profits instead of re-calculating)
        $categorySummary = collect($products)
            ->groupBy('category')
            ->map(function ($items, $category) {
                return [
                    'category' => $category,
                    'purchased' => $items->sum('purchased'),
                    'sold' => $items->sum('sold'),
                    'remaining' => $items->sum('remaining'),
                    'investment' => $items->sum('investment'),
                    'salesRevenue' => $items->sum('salesRevenue'),
                    'remainingAmount' => $items->sum('remainingAmount'),
                    'profit' => $items->sum('profit'), // ✅ now correct
                ];
            })
            ->values()
            ->toArray();
    
        return view('stock.index', compact(
            'categories',
            'products',
            'categorySummary',
            'start',
            'end'
        ));
    }
}
