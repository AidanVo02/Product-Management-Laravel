<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateOrderStatusRequest;
use App\Mail\OrderStatusUpdatedMail;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $phone = preg_replace('/\D+/', '', (string) $request->string('customer_phone'));

        $orders = Order::query()
            ->when($request->filled('customer_phone'), function ($query) use ($phone) {
                $rawPhoneSql = "REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(customer_phone, ' ', ''), '-', ''), '(', ''), ')', ''), '+', ''), '.', '')";

                return $query->where(function ($phoneQuery) use ($phone, $rawPhoneSql) {
                    $phoneQuery
                        ->where('customer_phone', 'like', '%' . $phone . '%')
                        ->orWhereRaw($rawPhoneSql . " LIKE ?", ['%' . $phone . '%']);
                });
            })
            ->when($request->filled('from_date'), fn($query) => $query->whereDate('ordered_at', '>=', $request->date('from_date')))
            ->when($request->filled('to_date'), fn($query) => $query->whereDate('ordered_at', '<=', $request->date('to_date')))
            ->when($request->filled('status'), fn($query) => $query->where('status', $request->string('status')))
            ->orderByDesc('ordered_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'statuses' => Order::STATUSES,
            'filters' => $request->only(['customer_phone', 'from_date', 'to_date', 'status']),
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['items.product', 'items']);

        return view('orders.show', [
            'order' => $order,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $validated = $request->validated();
        $oldStatus = $order->status;
        $newStatus = $validated['status'];

        if ($oldStatus !== $newStatus) {
            $order->update($validated);

            if (! empty($order->customer_email)) {
                Mail::to($order->customer_email)->send(new OrderStatusUpdatedMail($order, $oldStatus, $newStatus));
            }
        }

        return to_route('orders.show', $order)->with('success', 'Order status updated successfully.');
    }
}
