<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class PaystackWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $signature = $request->header('x-paystack-signature');
        $payload = $request->getContent();

        // verify signature
        $secret = config('services.paystack.secret');
        if (! hash_equals(hash_hmac('sha512', $payload, $secret), $signature)) {
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $event = $request->input('event', '');
        $data = $request->input('data', []);

        // charge.success: deposit completed (customer paid)
        if ($event === 'charge.success') {
            $reference = data_get($data, 'reference');

            $tx = Transaction::where('reference', $reference)->first();
            if ($tx && $tx->status === 'pending' && $tx->type === 'deposit') {
                $tx->status = 'success';
                $tx->meta = array_merge($tx->meta ?? [], ['paystack' => $data]);
                $tx->save();

                // credit user's wallet
                $user = $tx->user;
                $user->balance = $user->balance + $tx->amount;
                $user->save();
            }
        }

        // transfer.success or transfer.failed: withdrawal outcome
        if (in_array($event, ['transfer.success', 'transfer.failed', 'transfer.otp'])) {
            $reference = data_get($data, 'reference');
            $tx = Transaction::where('reference', $reference)->first();

            if ($tx && $tx->type === 'withdraw') {
                if ($event === 'transfer.success') {
                    $tx->status = 'success';
                } elseif ($event === 'transfer.failed') {
                    $tx->status = 'failed';
                    // refund user if previously deducted
                    $user = $tx->user;
                    $user->balance = $user->balance + $tx->amount;
                    $user->save();
                }
                $tx->meta = array_merge($tx->meta ?? [], ['paystack' => $data]);
                $tx->save();
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
