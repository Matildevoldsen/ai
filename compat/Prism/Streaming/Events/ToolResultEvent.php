<?php

namespace Prism\Prism\Streaming\Events;

use Prism\Prism\ValueObjects\ToolResult;

final class ToolResultEvent extends StreamEvent
{
    public function __construct(
        public readonly string $id,
        public readonly ToolResult $toolResult,
        public readonly int $timestamp,
        public readonly ?string $messageId = null,
        public readonly bool $successful = true,
        public readonly ?string $error = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'type' => 'tool_result',
            'id' => $this->id,
            'message_id' => $this->messageId,
            'tool_name' => $this->toolResult->toolName,
            'result' => $this->toolResult->result,
            'successful' => $this->successful,
            'error' => $this->error,
            'timestamp' => $this->timestamp,
        ];
    }
}
