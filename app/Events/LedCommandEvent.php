<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LedCommandEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $sessionId,
        public int $stepId,
        public string $main,
        public array $doigts,
    ) {}

    public function broadcastOn(): array
    {
        return [new Channel('clavier.commandes')];
    }

    public function broadcastAs(): string
    {
        return 'led.commande';
    }

    public function broadcastWith(): array
    {
        return [
            'session_id' => $this->sessionId,
            'step_id' => $this->stepId,
            'main' => $this->main,
            'doigts' => $this->doigts,
        ];
    }
}
