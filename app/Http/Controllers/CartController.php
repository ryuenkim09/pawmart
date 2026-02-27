<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use App\Mail\OrderPlacedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class CartController extends Controller
{
    protected function getCartItems()
    {
        if (Auth::check()) {
            // Get cart from database for authenticated users
            /** @var \App\Models\User $user */
            $user = Auth::user();
            return $user->cartItems()->with('product')->get();
        } else {
            // Return empty collection for guests (they'll use session if needed)
            return collect([]);
        }
    }

    public function index()
    {
        if (Auth::check()) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $cartItems = $user->cartItems()->with('product')->get();
            $items = $cartItems->map(function($item) {
                return ['product' => $item->product, 'quantity' => $item->quantity, 'id' => $item->id];
            })->toArray();
            $total = $cartItems->sum(function($item) {
                return $item->product->price * $item->quantity;
            });
        } else {
            // For guests, show message
            $items = [];
            $total = 0;
        }
        return view('cart.index', compact('items','total'));
    }

    public function add(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('status','Please log in to add items to cart.');
        }
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);
        
        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $data['product_id'])
            ->first();
        
        if ($cartItem) {
            $cartItem->increment('quantity', $data['quantity']);
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $data['product_id'],
                'quantity' => $data['quantity'],
            ]);
        }
        return redirect()->route('cart.index')->with('status','Product added to cart.');
    }

    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);
        $cartItem = CartItem::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $cartItem->update(['quantity' => $data['quantity']]);
        return redirect()->route('cart.index')->with('status','Cart updated.');
    }

    public function destroy($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        CartItem::where('id', $id)->where('user_id', Auth::id())->delete();
        return redirect()->route('cart.index')->with('status','Item removed from cart.');
    }

    public function showCheckout()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cartItems = $user->cartItems()->with('product')->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('status','Cart is empty.');
        }
        $items = $cartItems->map(function($item) {
            return ['product' => $item->product, 'quantity' => $item->quantity];
        })->toArray();
        $total = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });
        return view('checkout.index', compact('items','total'));
    }

    public function checkout(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $data = $request->validate([
            'payment_method' => 'required|in:online,cod',
        ]);
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $cartItems = $user->cartItems()->with('product')->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('status','Cart is empty.');
        }
        $order = Order::create([
            'user_id' => Auth::id(),
            'total' => 0,
            'status' => 'Pending',
            'payment_method' => $data['payment_method'],
            'payment_status' => $data['payment_method'] === 'online' ? 'pending' : 'unpaid',
        ]);
        $total = 0;
        foreach ($cartItems as $cartItem) {
            $product = $cartItem->product;
            $line = $product->price * $cartItem->quantity;
            $total += $line;
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $cartItem->quantity,
                'price' => $product->price,
            ]);
            // reduce stock
            $product->decrement('stock', $cartItem->quantity);
        }
        $order->update(['total' => $total]);
        // Clear the cart after order
        CartItem::where('user_id', Auth::id())->delete();

        // Send order confirmation email
        Mail::to($order->user->email)->send(new OrderPlacedMail($order));

        return redirect()->route('orders.index')->with('status','Order placed successfully.');
    }
}

