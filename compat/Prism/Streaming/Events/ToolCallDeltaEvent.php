<?php

namespace Prism\Prism\Streaming\Events;

final class ToolCallDeltaEvent extends StreamEvent
{
    public function __construct(
        public readonly string $id,
        public readonly int $timestamp,
        public readonly string $delta,
        public readonly ?string $toolCallId = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'type' => 'tool_call_delta',
            'id' => $this->id,
            'tool_call_id' => $this->toolCallId,
            'delta' => $this->delta,
            'timestamp' => $this->timestamp,
        ];
    }
}
