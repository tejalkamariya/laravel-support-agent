<?php

namespace App\Ai\Tools;

use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class LookupOrder implements Tool
{
    public function __construct(private User $user) {}
    /**
     * Get the description of the tool's purpose.
     */
    public function description(): Stringable|string
    {
        return 'Get the status of one order by its order number.';
    }

    /**
     * Execute the tool.
     */
    public function handle(Request $request): string
    {
        $order = Order::where('user_id', $this->user->id)
            ->where('order_number', $request['order_number'])
            ->first();

        return $order ? "Status: {$order->status}" : 'Order not found.';
    }

    /**
     * Get the tool's schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return ['order_number' => $schema->string()->required()];
    }
}
