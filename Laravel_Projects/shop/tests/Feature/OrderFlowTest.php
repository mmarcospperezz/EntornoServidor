<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_order_via_form_and_database_has_record()
    {
        $client = Client::create(['name' => 'Test', 'surname' => 'Client', 'address' => 'Addr']);
        $product = Product::create(['name' => 'Prod', 'price' => 9.99, 'size' => 'M', 'description' => null]);

        $response = $this->post(route('order.store'), [
            'client_id' => $client->id,
            'product_id' => $product->id,
            'date' => '2025-01-01'
        ]);

        $response->assertRedirect(route('index'));

        $this->assertDatabaseHas('orders', [
            'client_id' => $client->id,
            'product_id' => $product->id,
            'date' => '2025-01-01'
        ]);
    }

    public function test_delete_order_via_route_removes_record()
    {
        $client = Client::create(['name' => 'X', 'surname' => 'Y', 'address' => null]);
        $product = Product::create(['name' => 'P', 'price' => 5.00, 'size' => 'L', 'description' => null]);

        $order = Order::create(['client_id' => $client->id, 'product_id' => $product->id, 'date' => '2025-02-02']);

        $response = $this->delete(route('order.destroy', $order->id));

        $response->assertRedirect(route('index'));

        $this->assertDatabaseMissing('orders', [
            'id' => $order->id
        ]);
    }
}
