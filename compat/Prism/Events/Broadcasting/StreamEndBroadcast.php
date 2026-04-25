<?php

namespace Prism\Prism\Events\Broadcasting;

use Prism\Prism\Streaming\Events\StreamEndEvent;

final class StreamEndBroadcast extends StreamEventBroadcast
{
    public function broadcastAs(): string
    {
        return 'stream_end';
    }
}
