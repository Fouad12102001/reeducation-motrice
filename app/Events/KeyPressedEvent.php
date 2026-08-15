<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class KeyPressedEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public string $main,
        public string $doigt,
        public int $timestampMs,
    ) {}

    public function broadcastOn(): array
    {
        return [new Channel('clavier.evenements')];
    }

    public function broadcastAs(): string
    {
        return 'touche.pressee';
    }

    public function broadcastWith(): array
    {
        return [
            'main' => $this->main,
            'doigt' => $this->doigt,
            'timestamp_ms' => $this->timestampMs,
        ];
    }
}
