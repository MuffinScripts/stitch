<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    // Show Add Billing Form
    public function create()
    {
        return view('billings.create');
    }

    // Store entry by branch
    public function store(Request $request)
    {
        $request->validate([
            'date'            => 'required|date',
            'name'            => 'required|string',
            'category'        => 'required|string',
            'total_amount'    => 'required|numeric|min:0',
            'received_amount' => 'required|numeric|min:0',
        ]);

        Billing::create([
            'branch_id'       => auth()->id(),
            'date'            => $request->date,
            'name'            => $request->name,
            'category'        => $request->category,
            'total_amount'    => $request->total_amount,
            'received_amount' => $request->received_amount,
        ]);

        return redirect()->back()->with('success', 'Billing entry added.');
    }

    // List by branch + filter
    public function index(Request $request)
    {
        $filter   = $request->get('filter', 'all');
        $branchId = auth()->id();

        $billings = Billing::where('branch_id', $branchId)
            ->when($filter !== 'all', function ($q) use ($filter) {
                return $q->where('status', $filter);
            })
            ->get();

        return view('billings.index', compact('billings', 'filter'));
    }

    // Partial payment / Clear
    public function clearPending(Request $request, $id)
    {
        $request->validate([
            'received_amount' => 'required|numeric|min:1',
        ]);

        $billing = Billing::where('branch_id', auth()->id())
            ->findOrFail($id);

        $billing->received_amount += $request->received_amount;
        $billing->pending_amount   = $billing->total_amount - $billing->received_amount;
        $billing->status           = $billing->pending_amount <= 0 ? 'clear' : 'pending';

        $billing->save();

        return back()->with('success', 'Payment updated successfully.');
    }

    // Delete
    public function destroy($id)
    {
        $billing = Billing::where('branch_id', auth()->id())
            ->findOrFail($id);

        $billing->delete();

        return back()->with('success', 'Billing record deleted successfully.');
    }

    // Edit
public function edit($id)
{
    $billing = Billing::where('branch_id', auth()->id()) // use auth()->id()
        ->findOrFail($id);

    return view('billings.edit', compact('billing'));
}

    // Update
    public function update(Request $request, $id)
    {
        $request->validate([
            'date'            => 'required|date',
            'name'            => 'required|string',
            'category'        => 'required|string',
            'total_amount'    => 'required|numeric|min:0',
            'received_amount' => 'required|numeric|min:0',
        ]);

        $billing = Billing::where('branch_id', auth()->id())
            ->findOrFail($id);

        $billing->update([
            'branch_id'       => auth()->id(),
            'date'            => $request->date,
            'name'            => $request->name,
            'category'        => $request->category,
            'total_amount'    => $request->total_amount,
            'received_amount' => $request->received_amount,
        ]);

        return redirect()
            ->route('billings.index')
            ->with('success', 'Billing record updated successfully.');
    }
}
