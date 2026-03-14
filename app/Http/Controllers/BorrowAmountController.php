<?php

namespace App\Http\Controllers;

use App\Models\BorrowAmount;
use Illuminate\Http\Request;

class BorrowAmountController extends Controller
{
    // 1. Show all borrow records
    public function index(Request $request)
{
    $filter = $request->get('filter', 'all');

    $query = BorrowAmount::where('branch_id', auth()->id()); // ✅ filter by branch

    if ($filter === 'pending') {
        $borrowAmounts = $query->where('status', 'pending')->get();
    } elseif ($filter === 'clear') {
        $borrowAmounts = $query->where('status', 'clear')->get();
    } else {
        $borrowAmounts = $query->get();
    }

    return view('borrow.index', compact('borrowAmounts', 'filter'));
}

    // 2. Store new borrow record
    public function store(Request $request)
    {
        $request->validate([
            'date'            => 'required|date',
            'name'            => 'required|string',
            'phone_number'    => 'required|string',
            'category'        => 'required|string',
            'total_amount'    => 'required|numeric|min:0',
            'received_amount' => 'required|numeric|min:0',
        ]);

        $borrow = new BorrowAmount($request->all());
        $borrow->branch_id = auth()->id(); // ✅ assign branch

        $borrow->status = ($borrow->total_amount > $borrow->received_amount) ? 'pending' : 'clear';
        $borrow->save();

        return redirect()->back()->with('success', 'Borrow record added successfully.');
    }

    // 3. Add partial payment (clear pending)
    public function clearPending(Request $request, $id)
    {
        $request->validate([
            'received_amount' => 'required|numeric|min:1',
        ]);

        $borrow = BorrowAmount::findOrFail($id);

        // ✅ Add to received amount
        $borrow->received_amount += $request->received_amount;

        // ✅ Update status automatically
        if ($borrow->received_amount >= $borrow->total_amount) {
            $borrow->received_amount = $borrow->total_amount; // prevent over-payment
            $borrow->status = 'clear';
        } else {
            $borrow->status = 'pending';
        }

        $borrow->save();

        return redirect()->back()->with('success', 'Payment updated successfully.');
    }

    // 4. Delete borrow record
    public function destroy($id)
    {
        $borrow = BorrowAmount::findOrFail($id);
        $borrow->delete();

        return redirect()->back()->with('success', 'Borrow record deleted successfully.');
    }

    // 5. Show edit form
    public function edit($id)
    {
        $borrow = BorrowAmount::where('id', $id)
        ->where('branch_id', auth()->id()) // ✅ branch check
        ->firstOrFail();        return view('borrow.edit', compact('borrow'));
    }

    // 6. Update borrow record
    public function update(Request $request, $id)
    {
        $request->validate([
            'date'            => 'required|date',
            'name'            => 'required|string',
            'phone_number'    => 'required|string',
            'category'        => 'required|string',
            'total_amount'    => 'required|numeric|min:0',
            'received_amount' => 'required|numeric|min:0',
        ]);

        $borrow = BorrowAmount::findOrFail($id);
        $borrow->update($request->all());

        // ✅ Re-check status
        if ($borrow->received_amount >= $borrow->total_amount) {
            $borrow->status = 'clear';
        } else {
            $borrow->status = 'pending';
        }
        $borrow->save();

        return redirect()->route('borrow.index')->with('success', 'Borrow record updated successfully.');
    }
}
