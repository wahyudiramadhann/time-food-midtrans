<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MidtransController extends Controller
{
    public function createTransaction(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if ($order->status !== 'pending') {
            return redirect()->route('my-orders.show', $order)->with('error', 'Pesanan ini tidak menunggu pembayaran.');
        }

        if ($order->snap_token && $order->snap_redirect_url) {
            return redirect()->away($order->snap_redirect_url);
        }

        $serverKey = config('services.midtrans.server_key');
        if (! $serverKey || ! config('services.midtrans.client_key')) {
            throw ValidationException::withMessages(['payment' => 'Konfigurasi Midtrans belum lengkap. Periksa MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY di .env.']);
        }

        $orderId = 'TIMEFOOD-' . $order->id . '-' . Str::upper(Str::random(6));
        $customer = $request->user();

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) round($order->total),
            ],
            'item_details' => [[
                'id' => (string) $order->food_id,
                'price' => (int) round($order->total / max(1, $order->qty)),
                'quantity' => (int) $order->qty,
                'name' => Str::limit($order->food->nama ?? 'Pesanan TimeFood', 50, ''),
            ]],
            'customer_details' => [
                'first_name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->no_hp ?? '',
            ],
            'callbacks' => [
                'finish' => route('midtrans.finish', ['order' => $order->id]),
            ],
        ];

        $baseUrl = config('services.midtrans.is_production')
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->asJson()
            ->timeout(30)
            ->post($baseUrl . '/snap/v1/transactions', $payload);

        if (! $response->successful() || ! $response->json('token') || ! $response->json('redirect_url')) {
            report(new \RuntimeException('Midtrans Snap error: ' . $response->body()));
            return back()->with('error', 'Gagal membuat transaksi pembayaran. Silakan coba lagi.');
        }

        $order->forceFill([
            'midtrans_order_id' => $orderId,
            'snap_token' => $response->json('token'),
            'snap_redirect_url' => $response->json('redirect_url'),
            'payment_status' => 'pending',
        ])->save();

        return redirect()->away($response->json('redirect_url'));
    }

    public function finish(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()?->id, 403);

        // Redirect dari browser bukan bukti pembayaran. Status hanya diubah oleh webhook.
        return redirect()->route('my-orders.show', $order)
            ->with('info', 'Kami sedang memperbarui status pembayaran. Jika sudah membayar, tunggu beberapa saat lalu muat ulang halaman.');
    }

    public function notification(Request $request)
    {
        $data = $request->validate([
            'order_id' => ['required', 'string'],
            'status_code' => ['required', 'string'],
            'gross_amount' => ['required'],
            'signature_key' => ['required', 'string'],
            'transaction_status' => ['required', 'string'],
        ]);

        $serverKey = config('services.midtrans.server_key');
        abort_unless($serverKey, 500, 'Midtrans is not configured.');

        $expected = hash('sha512', $data['order_id'] . $data['status_code'] . $data['gross_amount'] . $serverKey);
        abort_unless(hash_equals($expected, $data['signature_key']), 403, 'Invalid Midtrans signature.');

        $order = Order::where('midtrans_order_id', $data['order_id'])->firstOrFail();
        abort_unless(abs((float) $data['gross_amount'] - (float) $order->total) < 0.01, 403, 'Payment amount mismatch.');

        $transactionStatus = $data['transaction_status'];
        $fraudStatus = $request->input('fraud_status');

        DB::transaction(function () use ($order, $transactionStatus, $fraudStatus, $data, $request) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $paymentStatus = $transactionStatus;

            if (($transactionStatus === 'capture' && $fraudStatus === 'accept') || $transactionStatus === 'settlement') {
                if ($lockedOrder->status === 'pending') {
                    $lockedOrder->status = 'paid';
                }
                $lockedOrder->payment_status = 'settlement';
                $lockedOrder->paid_at = now();
            } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire'], true)) {
                $lockedOrder->payment_status = $transactionStatus;
                if ($lockedOrder->status === 'pending') {
                    $lockedOrder->status = 'cancelled';
                    $food = $lockedOrder->food()->lockForUpdate()->first();
                    if ($food) {
                        $food->increment('stok', $lockedOrder->qty);
                        if ($food->status === 'habis' && $food->stok > 0) {
                            $food->update(['status' => 'aktif']);
                        }
                    }
                }
            } else {
                $lockedOrder->payment_status = $paymentStatus;
            }

            $lockedOrder->payment_type = $request->input('payment_type');
            $lockedOrder->midtrans_transaction_id = $request->input('transaction_id');
            $lockedOrder->midtrans_payload = $request->all();
            $lockedOrder->save();
        });

        return response()->json(['message' => 'Notification processed']);
    }
}
