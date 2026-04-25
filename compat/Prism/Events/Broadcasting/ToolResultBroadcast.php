<?php

namespace Prism\Prism\Events\Broadcasting;

final class ToolResultBroadcast extends StreamEventBroadcast
{
    public function broadcastAs(): string
    {
        return 'tool_result';
    }
}
