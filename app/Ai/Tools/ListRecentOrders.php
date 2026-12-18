<?php

namespace App\Ai\Tools;

use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class ListRecentOrders implements Tool
{
    public function __construct(private User $user) {}
    /**
     * Get the description of the tool's purpose.
     */
    public function description(): string
    {
        return 'List the customer\'s most recent orders with their status.';
    }

    /**
     * Execute the tool.
     */
    // public function handle(Request $request): Stringable|string
    // {
    //     //
    // }
    public function handle(Request $request): string
    {
        $limit = min((int) ($request['limit'] ?? 5), 10);

        $orders = Order::where('user_id', $this->user->id)
            ->latest()
            ->limit($limit)
            ->get(['order_number', 'status']);

        if ($orders->isEmpty()) {
            return 'No orders found.';
        }

        return $orders
            ->map(fn($o) => "{$o->order_number}: {$o->status}")
            ->implode("\n");
    }

    /**
     * Get the tool's schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
           'limit' => $schema->integer()->min(1)->max(10),
        ];
    }
}
