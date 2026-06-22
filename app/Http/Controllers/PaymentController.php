<?php

namespace App\Http\Controllers;

use App\Mail\OrderStatusUpdatedMail;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function show(Order $order): View
    {
        $order->load('items.product');

        return view('payments.show', [
            'order' => $order,
            'paymentMethods' => Order::PAYMENT_METHODS,
        ]);
    }

    public function confirm(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'payment_reference' => ['nullable', 'string', 'max:100'],
        ]);

        $oldStatus = $order->status;
        $newStatus = $oldStatus === 'pending' ? 'processing' : $oldStatus;

        $order->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
            'status' => $newStatus,
            'transaction_id' => $order->transaction_id ?: 'TXN-' . Str::upper(Str::random(12)),
        ]);

        if ($oldStatus !== $newStatus && ! empty($order->customer_email)) {
            Mail::to($order->customer_email)->send(new OrderStatusUpdatedMail($order, $oldStatus, $newStatus));
        }

        return redirect()->route('orders.show', $order)->with('success', 'Payment completed successfully.');
    }
}