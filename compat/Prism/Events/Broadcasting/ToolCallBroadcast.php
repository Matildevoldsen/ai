<?php

namespace Prism\Prism\Events\Broadcasting;

final class ToolCallBroadcast extends StreamEventBroadcast
{
    public function broadcastAs(): string
    {
        return 'tool_call';
    }
}
