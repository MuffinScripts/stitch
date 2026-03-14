<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $branchId = auth()->id();
        $start = $request->start_date;
        $end = $request->end_date;

        $orders = Order::where('status', 'incomplete')
            ->where('branch_id', $branchId);

        if ($start && $end) {
            $orders->whereBetween('date', [$start, $end]);
        }

        $orders = $orders->latest()->get();

        return view('orders.index', compact('orders', 'start', 'end'));
    }

    public function create()
    {
        return view('orders.create');
    }

    public function store(Request $request)
    {
        // Validate all required fields
        $validated = $request->validate([
            'customer_name'   => 'required|string|max:255',
            'customer_phone'  => 'required|string|max:20',
            'serial_number'   => 'required|string|max:100',
            'date'            => 'required|date',
            'total_amount'    => 'required|numeric|min:0',
            'received_amount' => 'required|numeric|min:0',
            // ✅ Add rules for your 45–50 extra fields here
            // Example:
            // 'customer_address' => 'nullable|string|max:255',
            // 'lambai' => 'nullable|numeric',
            // 'baazu' => 'nullable|numeric',
            // etc...
        ]);
    
        // Fetch previous delivered orders by **name and phone**
        $previousOrders = Order::where('customer_name', $request->customer_name)
            ->where('customer_phone', $request->customer_phone)
            ->where('status', 'delivered')
            ->get();
    
        // Sum previous makhrooz
        $previousMakhrooz = $previousOrders->sum('makhrooz_amount');
    
        // Reset old makhrooz in DB to prevent double counting
        foreach ($previousOrders as $prev) {
            $prev->makhrooz_amount = 0;
            $prev->save();
        }
    
        // Current order due
        $newOrderDue = $request->total_amount - $request->received_amount;
    
        // Calculate new balance including previous makhrooz
        $balanceAmount = $newOrderDue + $previousMakhrooz;
    
        // Create new order with all fillable fields
        $order = new Order($request->all()); // ✅ stores all 45–50 fillables
        $order->branch_id       = auth()->id();
        $order->balance_amount  = $balanceAmount;
        $order->makhrooz_amount = 0; // only set when delivered
        $order->status          = 'incomplete';
        $order->save();
    
        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    
    
    public function editUpdate(Request $request, Order $order)
    {
        // ✅ Validate input
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'serial_number' => 'required|string|max:100',
            'date' => 'required|date',
            'total_amount' => 'required|numeric|min:0',
            'received_amount' => 'required|numeric|min:0',
            'status' => 'nullable|string|in:completed,delivered,incomplete'
        ]);
    
        // ✅ Step 1: Get previous makhrooz (excluding this order)
        $lastOrder = Order::where('customer_phone', $request->customer_phone)
            ->where('id', '!=', $order->id) // exclude current order
            ->latest()
            ->first();
    
        $previousMakhrooz = $lastOrder ? $lastOrder->makhrooz_amount : 0;
    
        // ✅ Step 2: Calculate unpaid for this order
        $newDue = $request->total_amount - $request->received_amount;
    
        // ✅ Step 3: Calculate final balance (previous + this order unpaid)
        $finalBalance = $previousMakhrooz + $newDue;
    
        // ✅ Step 4: Update fields
        $order->fill($request->except('total_amount', 'received_amount', 'status'));
    
$order->total_amount = $request->total_amount;
$order->received_amount = $request->received_amount;
if ($request->total_amount != $order->total_amount || $request->received_amount != $order->received_amount) {
    $order->balance_amount = $finalBalance;
}
// Only update makhrooz if status is delivered
if ($request->status === 'delivered') {
    $order->makhrooz_amount = $finalBalance;
} else {
    $order->makhrooz_amount = 0;
}
    
        if ($request->status) {
            $order->status = $request->status;
        }
    
        $order->save();
    
        return redirect()->route('orders.index')->with('success', 'Order updated successfully.');
    }




    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }

public function edit($id)
{
    $order = Order::findOrFail($id);

    // Calculate previous (makhrooz) and pending balances
    $order->makhrooz_amount = $order->total_amount - $order->received_amount - $order->balance_amount;
    if ($order->makhrooz_amount < 0) {
        $order->makhrooz_amount = abs($order->makhrooz_amount);
    }

    $order->pending_amount = ($order->total_amount - $order->received_amount) + $order->makhrooz_amount;

    return view('orders.edit', compact('order'));
}

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'status' => 'nullable|string|in:completed,delivered,incomplete',
            'receiving_amount' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0'
        ]);
    
        $receivingAmount = $request->receiving_amount ?? 0;
        $discount = $request->discount ?? 0;
    
        // Final bill after discount
        $finalAmount = max(0, $order->balance_amount - $discount);
    
        // New makhrooz calculation
$newMakhrooz = $finalAmount - $receivingAmount;
        if ($newMakhrooz < 0) {
            $newMakhrooz = 0; // Prevent negative
        }
    
        // Update fields
        $order->customer_name = $request->customer_name;
        $order->customer_phone = $request->customer_phone;
        $order->discount = $discount;
    
        // ✅ Only this line changed — adds new amount to existing one
        $order->received_amount = ($order->received_amount ?? 0) + $receivingAmount;
    
        $order->makhrooz_amount = $newMakhrooz;
    
        if ($request->status) {
            $order->status = $request->status;
        }
    
        $order->save();
    
        return redirect()->route('orders.completed')->with('success', 'Order updated successfully!');
    }
    

    public function updateStatusI(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:incomplete,completed,delivered'
        ]);

        $order->status = $request->status;
        $order->save();

        return back()->with('success', 'Status updated successfully!');
    }

    public function makhrooz(Request $request)
    {
        $branchId = auth()->id();
    
        $query = Order::where('branch_id', $branchId)
            ->where('status', 'delivered')
            ->where('makhrooz_amount', '>', 0);
    
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }
    
        // Group by name + phone and sum makhrooz
        $orders = $query->get()
        ->groupBy(function($item) {
            return $item->customer_name.'-'.$item->customer_phone;
        })
        ->flatMap(function($group) {
            $totalMakhrooz = $group->sum('makhrooz_amount');
            return $group->map(function($order) use ($totalMakhrooz) {
                $order->total_makhrooz = $totalMakhrooz;
                return $order;
            });
        });
    
    
        return view('orders.makhrooz', compact('orders'));
    }
    
    

    public function completedOrders(Request $request)
    {
        $branchId = auth()->id();
        $start = $request->start_date;
        $end = $request->end_date;

        $orders = Order::where('status', 'completed')
            ->where('branch_id', $branchId);

        if ($start && $end) {
            $orders->whereBetween('created_at', [$start, $end]);
        }

        $orders = $orders->latest()->get();

        return view('orders.completed', compact('orders', 'start', 'end'));
    }

    public function delivered(Request $request)
    {
        $branchId = auth()->id();
        $start = $request->start_date;
        $end = $request->end_date;

        $orders = Order::where('status', 'delivered')
            ->where('branch_id', $branchId);

        if ($start && $end) {
            $orders->whereBetween('created_at', [$start, $end]);
        }

        $orders = $orders->get();

        return view('orders.delivered', compact('orders', 'start', 'end'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $status = $request->input('status');

        if (in_array($status, ['on hold', 'completed', 'delivered'])) {
            $order->status = $status;
            $order->save();
        }

        return redirect()->back()->with('success', 'Order status updated successfully!');
    }

    public function show($id)
    {
        $order = Order::findOrFail($id);
        return view('orders.show', compact('order'));
    }
    public function fetchCustomer(Request $request)
    {
        $phone = $request->customer_phone;
        $name = $request->customer_name;
    
        if (!$name) {
            // Step 1 → Only phone given → return list of names
            $names = Order::where('customer_phone', $phone)
                ->pluck('customer_name')
                ->unique()
                ->values();
    
            return response()->json([
                'success' => true,
                'names' => $names
            ]);
        } else {
            // Step 2 → Phone + Name → return latest record + sum of makhrooz amounts
            $latestRecord = Order::where('customer_phone', $phone)
                ->where('customer_name', $name)
                ->latest()
                ->first();
    
            // ✅ Get total makhrooz amount for this customer (phone + name)
            $totalMakhrooz = Order::where('customer_phone', $phone)
                ->where('customer_name', $name)
                ->sum('makhrooz_amount');
    
            if ($latestRecord) {
                return response()->json([
                    'success' => true,
                    'data' => $latestRecord,
                    'total_makhrooz' => $totalMakhrooz // 👈 Send total sum
                ]);
            }
    
            return response()->json(['success' => false]);
        }
    }
    
    
    
    


    public function downloadPdf($id)
    {
        $order = Order::findOrFail($id);
        $pdf = Pdf::loadView('orders.pdf', compact('order'))->setPaper('a4');
        return $pdf->download("order_{$order->serial_number}.pdf");
    }

public function whatsapp($id)
{
    $order = Order::findOrFail($id);

    // Generate PDF
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('orders.pdf', compact('order'));

    // Save to public path
    $filename = 'order_' . $order->id . '.pdf';
    $pdf->save(public_path('pdf/' . $filename));

    // Create full link to the PDF
    $pdfUrl = asset('pdf/' . $filename);

    // WhatsApp share link
    $message = urlencode("Here is the order detail PDF:\n" . $pdfUrl);
    return redirect()->away("https://wa.me/?text=$message");
}

public function clearMakhrooz(Request $request)
{
    $request->validate([
        'customer_phone' => 'required',
        'payment_amount' => 'required|numeric|min:1',
    ]);

    $branchId = auth()->id();

    // Find all orders of this customer with makhrooz pending
    $orders = Order::where('branch_id', $branchId)
        ->where('customer_phone', $request->customer_phone)
        ->where('makhrooz_amount', '>', 0)
        ->orderBy('created_at', 'asc')
        ->get();

    if ($orders->isEmpty()) {
        return back()->with('error', 'No makhrooz amount found for this customer.');
    }

    $remainingPayment = $request->payment_amount;

    foreach ($orders as $order) {
        if ($remainingPayment <= 0) break;

        if ($remainingPayment >= $order->makhrooz_amount) {
            $remainingPayment -= $order->makhrooz_amount;
            $order->received_amount += $order->makhrooz_amount;
            $order->makhrooz_amount = 0;
        } else {
            $order->makhrooz_amount -= $remainingPayment;
            $order->received_amount += $remainingPayment;
            $remainingPayment = 0;
        }

        $order->save();
    }

    return back()->with('success', 'Makhrooz payment updated successfully.');
}

public function orderList(Request $request)
{
    $branchId = auth()->id();
    $start = $request->start_date;
    $end = $request->end_date;

    // Fetch all orders of the logged-in branch
    $orders = Order::where('branch_id', $branchId);

    if ($start && $end) {
        $orders->whereBetween('created_at', [$start, $end]);
    }

    $orders = $orders->latest()->get();

    return view('orders.list', compact('orders', 'start', 'end'));
}

public function customers()
{
    $branchId = auth()->id();

    // ✅ Fetch all unique customers (distinct by name)
    $customers = \DB::table('orders')
        ->select('customer_name', 'customer_phone')
        ->where('branch_id', $branchId)
        ->whereNotNull('customer_name')
        ->where('customer_name', '!=', '')
        ->distinct()
        ->orderBy('customer_name', 'asc')
        ->get();

    return view('orders.customers', compact('customers'));
}

}


