<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReturnRequest;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $status   = $request->get('status', 'all');
        $query    = ReturnRequest::with(['user', 'product', 'order'])->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $returns = $query->paginate(20);

        return view('admin.returns.index', compact('returns', 'status'));
    }

    public function show(ReturnRequest $return)
    {
        $return->load(['user', 'product', 'order.items']);
        return view('admin.returns.show', compact('return'));
    }

    public function approve(ReturnRequest $return)
    {
        $return->update(['status' => 'approved']);

        // Restore stock
        $return->product->increment('stock', $return->quantity);

        // Log stock change
        StockHistory::create([
            'product_id' => $return->product_id,
            'user_id'    => Auth::id(),
            'change_qty' => $return->quantity,
            'reason'     => 'return',
            'note'       => 'Return request #' . $return->id . ' approved.',
        ]);

        return back()->with('success', 'Return approved. Stock restored.');
    }

    public function reject(ReturnRequest $return)
    {
        $return->update(['status' => 'rejected']);
        return back()->with('success', 'Return request rejected.');
    }

    public function complete(ReturnRequest $return)
    {
        $return->update(['status' => 'completed']);
        return back()->with('success', 'Return marked as completed.');
    }
}
