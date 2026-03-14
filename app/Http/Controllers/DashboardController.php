<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\SaleInventory;
use App\Models\Order;
use App\Models\Inventory;
use App\Models\Expense;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        return redirect()->route('dashboard.summary');
    }

    public function summary(Request $request)
    {
        // ✅ Check if user is admin
        $isAdmin = auth()->user()->role === 'admin';

        // ✅ Branch ID logic
        if ($isAdmin) {
            $branchId = $request->branch_id ?: auth()->id();
            $selectedBranch = $request->branch_id;
            $allBranches = User::where('role', '!=', 'admin')->get(['id', 'name']);
        } else {
            $branchId = auth()->id();
            $selectedBranch = null;
            $allBranches = collect();
        }

        // ✅ Always default to "all (from day one)"
        $filterType = $request->filter ?? 'all';

        if ($filterType === 'custom' && $request->start_date && $request->end_date) {
            // Custom range
            $start = $request->start_date;
            $end   = $request->end_date;
        } elseif ($filterType === 'monthly') {
            // Current month
            $start = now()->startOfMonth()->toDateString();
            $end   = now()->endOfMonth()->toDateString();
        } else {
            // ✅ Default: show all data (from earliest available record)
            $firstOrderDate = Order::min('date');
            $firstSaleDate = SaleInventory::min('sale_date');
            $firstPurchaseDate = Inventory::min('entry_date');

            // Pick earliest date among all tables
            $start = collect([$firstOrderDate, $firstSaleDate, $firstPurchaseDate])
                ->filter() // remove nulls
                ->min() ?? now()->startOfYear()->toDateString();

            $end = now()->toDateString();
            $filterType = 'all';
        }

        // ✅ Define categories dynamically
        $categories = ['Watch', 'Perfume', 'Fabric', 'Button','Cosmetic'];

        // ✅ SALES SUMMARY
        $salesSummary = SaleInventory::select(
                'category',
                DB::raw('SUM(quantity) as total_sold'),
                DB::raw('SUM(total_price) as total_sales')
            )
            ->where('branch_id', $branchId)
            ->whereBetween('sale_date', [$start, $end])
            ->whereIn('category', $categories)
            ->groupBy('category')
            ->get()
            ->keyBy('category');

        foreach ($categories as $cat) {
            if (!isset($salesSummary[$cat])) {
                $salesSummary[$cat] = (object)[
                    'category' => $cat,
                    'total_sold' => 0,
                    'total_sales' => 0
                ];
            }
        }

        $totalSoldQty = $salesSummary->sum('total_sold');
        $totalSalesAmount = $salesSummary->sum('total_sales');

        // ✅ CATEGORY SUMMARY (Stock + Profit)
        $categorySummary = Inventory::select(
                'category',
                DB::raw('COALESCE(SUM(quantity),0) as purchased'),
                DB::raw('COALESCE(SUM(total_price),0) as investment')
            )
            ->where('branch_id', $branchId)
            ->whereBetween('entry_date', [$start, $end])
            ->groupBy('category')
            ->get()
            ->map(function ($row) use ($salesSummary) {
                $soldQty = $salesSummary[$row->category]->total_sold ?? 0;
                $salesRevenue = $salesSummary[$row->category]->total_sales ?? 0;

                return (object)[
                    'category'        => $row->category,
                    'purchased'       => $row->purchased,
                    'investment'      => $row->investment,
                    'sold'            => $soldQty,
                    'salesRevenue'    => $salesRevenue,
                    'remaining'       => $row->purchased - $soldQty,
                    'remainingAmount' => ($row->purchased > 0)
                        ? ($row->investment / $row->purchased) * ($row->purchased - $soldQty)
                        : 0,
                    'profit' => ($row->purchased > 0 && $soldQty > 0)
                        ? $salesRevenue - (($row->investment / $row->purchased) * $soldQty)
                        : 0,
                ];
            });





// ✅ DISCOUNT SUMMARY (SEPARATE)
$discountedQty = Order::where('branch_id', $branchId)
    ->whereBetween('date', [$start, $end])
    ->where('discount', '>', 0)
    ->sum('quantity');

$discountSummary = Order::where('branch_id', $branchId)
    ->whereBetween('date', [$start, $end])
    ->sum('discount');



        // ✅ STITCHING SUMMARY
        $stitchingSummary = Order::select(
                'status',
                DB::raw('SUM(quantity) as total_suits'),
                DB::raw('SUM(total_amount) as order_amount'),
                DB::raw('SUM(received_amount) as received_amount'),
                DB::raw('SUM(balance_amount) as balance_amount'),
                DB::raw('SUM(makhrooz_amount) as makhrooz_amount')
            )
            ->where('branch_id', $branchId)
            ->whereBetween('date', [$start, $end])
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $deliveredRevenue = $stitchingSummary['delivered']->order_amount ?? 0;

        // ✅ EXPENSE SUMMARY
        $expenseSummary = Expense::where('branch_id', $branchId)
            ->whereBetween('date', [$start, $end])
            ->get();
        $totalExpenses = $expenseSummary->sum('amount');

        // ✅ PURCHASE SUMMARY
        $purchaseSummary = Inventory::select(
                'category',
                DB::raw('SUM(quantity) as total_purchased'),
                DB::raw('SUM(total_price) as total_purchase_amount')
            )
            ->where('branch_id', $branchId)
            ->whereBetween('entry_date', [$start, $end])
            ->whereIn('category', $categories)
            ->groupBy('category')
            ->get()
            ->keyBy('category');

        foreach ($categories as $cat) {
            if (!isset($purchaseSummary[$cat])) {
                $purchaseSummary[$cat] = (object)[
                    'category' => $cat,
                    'total_purchased' => 0,
                    'total_purchase_amount' => 0
                ];
            }
        }

        $totalPurchasedQty = $purchaseSummary->sum('total_purchased');
        $totalPurchaseAmount = $purchaseSummary->sum('total_purchase_amount');

        // ✅ MAKHROOZ SUMMARY
        $query = Order::where('makhrooz_amount', '>', 0)
            ->where('status', 'delivered')
            ->where('branch_id', $branchId);

        // Optional date filter for makhrooz
        if ($filterType !== 'all' && $request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$start, $end]);
        }

        $orders = $query->get();
        $grandTotal = $orders->sum('makhrooz_amount');
        $totalEntries = $orders->count();

        // ✅ Net Profit Calculation
        $netProfit = ($totalSalesAmount + $deliveredRevenue) - $totalExpenses - $grandTotal;

        // ✅ Return to Blade
        return view('dashboard.summary', compact(
            'salesSummary', 'totalSoldQty', 'totalSalesAmount',
            'purchaseSummary', 'totalPurchasedQty', 'totalPurchaseAmount',
            'stitchingSummary', 'deliveredRevenue', 'totalExpenses', 'expenseSummary',
            'netProfit', 'start', 'end', 'categories',
            'isAdmin', 'allBranches', 'selectedBranch', 'grandTotal', 'totalEntries',
            'categorySummary', 'filterType', 'discountSummary',  
'discountedQty'

        ));
    }
}
