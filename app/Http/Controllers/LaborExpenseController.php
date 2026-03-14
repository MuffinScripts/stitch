<?php

namespace App\Http\Controllers;

use App\Models\Labor;
use App\Models\LaborExpense;
use Illuminate\Http\Request;

class LaborExpenseController extends Controller
{
    public function create()
    {
        $labors = Labor::all();
        return view('labor_expenses.create', compact('labors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'expense_date' => 'required|date',
            'labors.*.id' => 'required|exists:labors,id',
            'labors.*.amount' => 'nullable|numeric',
            'labors.*.note' => 'nullable|string',
        ]);

        foreach ($request->labors as $laborData) {
            if (!empty($laborData['amount'])) {
                LaborExpense::create([
                    'labor_id' => $laborData['id'],
                    'expense_date' => $request->expense_date,
                    'amount' => $laborData['amount'],
                    'note' => $laborData['note'] ?? null,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Expenses recorded successfully.');
    }
    public function report(Request $request)
{
    $date = $request->input('date', now()->toDateString());

    $expenses = LaborExpense::with('labor')
        ->whereDate('expense_date', $date)
        ->get();

    $total = $expenses->sum('amount');

    return view('labor_expenses.report', compact('expenses', 'date', 'total'));
}
}
