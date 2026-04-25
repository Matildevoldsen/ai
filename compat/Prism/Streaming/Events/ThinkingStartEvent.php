<?php

namespace Prism\Prism\Streaming\Events;

final class ThinkingStartEvent extends StreamEvent
{
    public function __construct(
        public readonly string $id,
        public readonly int $timestamp,
        public readonly ?string $reasoningId = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ['type' => 'thinking_start', 'id' => $this->id, 'reasoning_id' => $this->reasoningId, 'timestamp' => $this->timestamp];
    }
}
