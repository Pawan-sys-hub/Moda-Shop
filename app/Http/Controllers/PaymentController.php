<?php

namespace App\Http\Controllers;

use App\Helpers\EsewaHelper;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function pay(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $transactionUuid = (string) Str::uuid();
        $order->update(['transaction_uuid' => $transactionUuid]);

        $productCode = config('services.esewa.product_code');
        $totalAmount = EsewaHelper::formatAmount($order->total_amount); // e.g. "7055.00"
        $signature   = EsewaHelper::generateSignature($totalAmount, $transactionUuid, $productCode);

        return view('payment.esewa-redirect', [
            'amount'             => $totalAmount,
            'tax_amount'         => '0',
            'total_amount'       => $totalAmount,
            'transaction_uuid'   => $transactionUuid,
            'product_code'       => $productCode,
            'success_url'        => route('esewa.success'),
            'failure_url'        => route('esewa.failure'),
            'signed_field_names' => 'total_amount,transaction_uuid,product_code',
            'signature'          => $signature,
            'payment_url'        => config('services.esewa.payment_url'),
        ]);
    }

    public function success(Request $request)
    {
        $data = $request->query('data');
        if (!$data) {
            return redirect()->route('checkout')->with('error', 'Payment verification failed. No data received.');
        }

        $decoded = json_decode(base64_decode($data), true);

        if (!$decoded || !EsewaHelper::verifySignature($decoded)) {
            return redirect()->route('home')->with('error', 'Payment signature verification failed.');
        }

        // Verify with eSewa status API or check signature-verified payload status
        $statusInPayload = isset($decoded['status']) && strtoupper($decoded['status']) === 'COMPLETE';
        $serverVerified  = EsewaHelper::verifyPaymentWithServer(
            $decoded['transaction_uuid'],
            $decoded['total_amount']
        );

        if (!$serverVerified && !$statusInPayload) {
            \Log::warning('eSewa status check failed', ['decoded' => $decoded]);
            return redirect()->route('home')->with('error', 'Payment could not be verified with eSewa. Please contact support.');
        }

        $order = Order::where('transaction_uuid', $decoded['transaction_uuid'])->firstOrFail();
        $order->update(['payment_status' => 'paid', 'order_status' => 'processing']);

        return redirect()->route('order.confirmation', $order->id)->with('success', 'Payment successful! Order confirmed.');
    }

    public function failure(Request $request)
    {
        // Try to find and mark the pending order as failed
        if ($request->filled('transaction_uuid')) {
            Order::where('transaction_uuid', $request->transaction_uuid)
                ->update(['payment_status' => 'failed']);
        }

        return redirect()->route('profile.index')->with('error', 'Payment Not Completed — your eSewa payment was not successful. Your order is saved; you can retry payment or contact support.');
    }
}
