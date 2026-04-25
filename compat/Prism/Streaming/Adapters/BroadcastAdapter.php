<?php

namespace Prism\Prism\Streaming\Adapters;

use Illuminate\Broadcasting\Channel;
use Prism\Prism\Events\Broadcasting\StreamEndBroadcast;
use Prism\Prism\Events\Broadcasting\StreamEventBroadcast;
use Prism\Prism\Events\Broadcasting\ToolCallBroadcast;
use Prism\Prism\Events\Broadcasting\ToolResultBroadcast;
use Prism\Prism\Streaming\Events\StreamEvent;
use Prism\Prism\Streaming\Events\StreamEndEvent;
use Prism\Prism\Streaming\Events\ToolCallEvent;
use Prism\Prism\Streaming\Events\ToolResultEvent;

class BroadcastAdapter
{
    /**
     * @param  Channel|array<int, Channel|string>  $channels
     */
    public function __construct(
        protected Channel|array $channels,
    ) {}

    protected function broadcastEvent(StreamEvent $event): StreamEventBroadcast
    {
        return match (true) {
            $event instanceof ToolCallEvent => new ToolCallBroadcast($event, $this->channels),
            $event instanceof ToolResultEvent => new ToolResultBroadcast($event, $this->channels),
            $event instanceof StreamEndEvent => new StreamEndBroadcast($event, $this->channels),
            default => new class($event, $this->channels) extends StreamEventBroadcast {
                public function broadcastAs(): string
                {
                    return $this->event->eventKey();
                }
            },
        };
    }
}
