<?php

namespace Tests\Feature;

use App\Ai\Tools\ListRecentOrders;
use App\Ai\Tools\LookupOrder;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Ai\Tools\Request;
use Tests\TestCase;


class OrderToolsTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    // public function test_example(): void
    // {
    //     $response = $this->get('/');

    //     $response->assertStatus(200);
    // }
    use DatabaseTransactions;
    public function test_user_cannot_see_another_users_order(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        Order::forceCreate(['user_id' => $owner->id, 'order_number' => 'ORD-1', 'status' => 'Shipped']);

        $result = (new LookupOrder($other))->handle(new Request(['order_number' => 'ORD-1']));

        $this->assertSame('Order not found.', $result);
    }
    public function test_list_shows_only_own_orders(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        Order::forceCreate(['user_id' => $owner->id, 'order_number' => 'ORD-1', 'status' => 'Shipped']);
        Order::forceCreate(['user_id' => $other->id, 'order_number' => 'ORD-2', 'status' => 'Delivered']);

        $result = (new ListRecentOrders($owner))->handle(new Request([]));

        $this->assertStringContainsString('ORD-1', $result);
        $this->assertStringNotContainsString('ORD-2', $result);
    }
}
