<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Mail\OrderCancelledMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderHistoryController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->with('items.product')->orderBy('created_at','desc')->paginate(15);
        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // ensure the order belongs to current user
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        $order->load('items.product');
        return view('orders.show', compact('order'));
    }

    /**
     * Cancel a pending order if user owns it and admin has not processed it.
     */
    public function cancel(Order $order, Request $request): RedirectResponse
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'Pending') {
            return redirect()->route('orders.show', $order)->with('status','Order cannot be cancelled.');
        }

        // restock products
        $order->load('items.product');
        foreach ($order->items as $item) {
            if ($item->product) {
                $item->product->increment('stock', $item->quantity);
            }
        }

        // refund logic for online payments
        if ($order->payment_method === 'online') {
            if ($order->payment_status === 'paid') {
                // in real app this would call payment gateway refund
                $order->payment_status = 'refunded';
            }
            // if still pending/failed there's nothing to refund
        }

        $order->status = 'Canceled';
        $order->save();

        // Send cancellation email
        Mail::to($order->user->email)->send(new OrderCancelledMail($order));

        return redirect()->route('orders.index')->with('status','Order cancelled successfully.');
    }
}
