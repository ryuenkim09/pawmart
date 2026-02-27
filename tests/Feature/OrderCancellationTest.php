<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCancellationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_cancel_their_pending_online_order_and_inventory_is_restored_and_payment_refunded()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 10, 'price' => 100]);

        $order = Order::create([
            'user_id' => $user->id,
            'total' => 200,
            'status' => 'Pending',
            'payment_method' => 'online',
            'payment_status' => 'paid',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 100,
        ]);

        // simulate stock decrement at checkout
        $product->decrement('stock', 2);
        $this->assertEquals(8, $product->fresh()->stock);

        $response = $this->actingAs($user)
            ->post(route('orders.cancel', $order));

        $response->assertRedirect(route('orders.index'));
        $response->assertSessionHas('status', 'Order cancelled successfully.');

        $order->refresh();
        $this->assertEquals('Canceled', $order->status);
        $this->assertEquals('refunded', $order->payment_status);

        $this->assertEquals(10, $product->fresh()->stock);
    }

    /** @test */
    public function user_cannot_cancel_order_that_is_not_pending()
    {
        $user = User::factory()->create();
        $order = Order::create(['user_id' => $user->id, 'total' => 0, 'status' => 'Processing']);

        $this->actingAs($user)
            ->post(route('orders.cancel', $order))
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionHas('status', 'Order cannot be cancelled.');
    }

    /** @test */
    public function other_user_cannot_cancel_someone_elses_order()
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $order = Order::create(['user_id' => $other->id, 'total' => 0, 'status' => 'Pending']);

        $this->actingAs($user)
            ->post(route('orders.cancel', $order))
            ->assertStatus(403);
    }
}
