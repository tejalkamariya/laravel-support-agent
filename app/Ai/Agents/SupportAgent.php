<?php

namespace App\Ai\Agents;

use App\Ai\Tools\ListRecentOrders;
use App\Ai\Tools\LookupOrder;
use App\Models\User;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Promptable;
use Laravel\Ai\Providers\Tools\ProviderTool;
use Stringable;

class SupportAgent implements Agent, Conversational, HasTools
{
    use Promptable;
    public function __construct(public User $user) {}
    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return 'You are a support assistant. Use the tool to check orders. Never guess a status.';
    }

    /**
     * Get the list of messages comprising the conversation so far.
     *
     * @return Message[]
     */
    public function messages(): iterable
    {
        return [];
    }

    /**
     * Get the tools available to the agent.
     *
     * @return list<Agent|Tool|ProviderTool>
     */
    public function tools(): iterable
    {
        return [
            new LookupOrder($this->user),
            new ListRecentOrders($this->user)
        ];
    }
}
