<?php

namespace Prism\Prism\Streaming\Events;

use Prism\Prism\ValueObjects\ToolCall;

final class ToolCallEvent extends StreamEvent
{
    public function __construct(
        public readonly string $id,
        public readonly ToolCall $toolCall,
        public readonly int $timestamp,
        public readonly ?string $messageId = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'type' => 'tool_call',
            'id' => $this->id,
            'message_id' => $this->messageId,
            'tool_name' => $this->toolCall->name,
            'arguments' => $this->toolCall->arguments,
            'timestamp' => $this->timestamp,
        ];
    }
}
