<?php

namespace Prism\Prism\Events\Broadcasting;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Prism\Prism\Streaming\Events\StreamEvent;

abstract class StreamEventBroadcast implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    /**
     * @param  Channel|array<int, Channel|string>  $channels
     */
    public function __construct(
        public readonly StreamEvent $event,
        public readonly Channel|array $channels,
    ) {}

    /**
     * @return Channel|array<int, Channel|string>
     */
    public function broadcastOn(): Channel|array
    {
        return $this->channels;
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        /** @var array<string, mixed> $payload */
        $payload = $this->event->toArray();

        return $payload;
    }
}
