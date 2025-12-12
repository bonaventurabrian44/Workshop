<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use Illuminate\Support\Facades\Log;

class MidtransCallbackController extends Controller
{
    public function handle(Request $request)
    {
        Log::info('Midtrans Callback Masuk', $request->all());

        $serverKey = config('midtrans.server_key');

        $expectedSignature = hash(
            'sha512',
            $request->order_id .
            $request->status_code .
            $request->gross_amount .
            $serverKey
        );

        if ($expectedSignature !== $request->signature_key) {
            Log::error('Invalid signature', [
                'expected' => $expectedSignature,
                'received' => $request->signature_key
            ]);

            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $invoice = Invoice::where('order_number', $request->order_id)->first();

        if (!$invoice) {
            Log::error('Invoice not found', ['order_id' => $request->order_id]);
            return response()->json(['message' => 'Invoice not found'], 404);
        }

        switch ($request->transaction_status) {
            case 'settlement':
            case 'capture':
                $invoice->status = 'paid';
                break;

            case 'pending':
                $invoice->status = 'pending';
                break;

            case 'expire':
            case 'cancel':
            case 'deny':
                $invoice->status = 'failed';
                break;
        }

        $invoice->payment_method = $request->payment_type;
        $invoice->save();

        return response()->json(['message' => 'Callback processed']);
    }
}
