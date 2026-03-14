<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use Carbon\Carbon;

class ExpenseController extends Controller
{
    // ✅ Index: show only this user's branch expenses
public function index(Request $request)
{
$branchId = auth()->user()->branch_id ?? auth()->id();
$query = Expense::where('branch_id', $branchId);
    // Apply date filters
    if ($request->start_date && $request->end_date) {
        $query->whereBetween('date', [$request->start_date, $request->end_date]);
    } elseif ($request->filter === 'today') {
        $query->whereDate('date', Carbon::today());
    } elseif ($request->filter === 'last_7_days') {
        $query->whereBetween('date', [Carbon::now()->subDays(6), Carbon::today()]);
    } elseif ($request->filter === 'last_30_days') {
        $query->whereBetween('date', [Carbon::now()->subDays(29), Carbon::today()]);
    }

    // ✅ Latest inserted records first
$expenses = $query
    ->orderBy('created_at', 'desc')
    ->get();
    // Summary by category
    $summary = $expenses->groupBy('category')->map(function ($group) {
        return $group->sum('amount');
    });

    return view('expenses.index', compact('expenses', 'summary'));
}

    // ✅ Create form
    public function create()
    {
        return view('expenses.create');
    }

    // ✅ Store multiple expenses with branch_id
    public function store(Request $request)
    {
        $request->validate([
            'expenses.*.date' => 'required|date',
            'expenses.*.category' => 'required|string',
            'expenses.*.amount' => 'required|numeric|min:0',
            // Only validate category_type if user is admin
            'expenses.*.category_type' => [
                function ($attribute, $value, $fail) {
                    if (auth()->user()->id == 1 || auth()->user()->branch == 'admin') {
                        if (empty($value)) {
                            $fail('The category type field is required for admin.');
                        }
                    }
                }
            ],
        ]);
    
        foreach ($request->expenses as $expense) {
            $data = [
                'date' => $expense['date'],
                'category' => $expense['category'],
                'amount' => $expense['amount'],
                'branch_id' => auth()->user()->branch_id ?? auth()->id(), // ✅ use branch_id if available
            ];
    
            // ✅ Only set category_type for admins
            if (auth()->user()->id == 1 || auth()->user()->branch == 'admin') {
                $data['category_type'] = $expense['category_type'] ?? null;
            }
    
            Expense::create($data);
        }
    
        return redirect()->back()->with('success', 'Expenses saved successfully!');
    }

    // ✅ Delete only if belongs to branch
    public function destroy($id)
    {
        $expense = Expense::where('id', $id)
            ->where('branch_id', auth()->id()) // ✅ restrict delete access
            ->firstOrFail();

        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Expense deleted successfully.');
    }
    public function edit($id)
    {
        $expense = Expense::findOrFail($id); // ✅ Correct variable name
        return view('expenses.edit', compact('expense')); // ✅ Pass correctly to view
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
        ]);
    
        $expense = Expense::findOrFail($id); // ✅ Retrieve the expense
    
        $expense->date = $validated['date'];
        $expense->category = $validated['category'];
        $expense->amount = $validated['amount'];
    
        $expense->save();
    
        return redirect()->route('expenses.index')->with('success', 'Expense updated successfully!');
    }


}
