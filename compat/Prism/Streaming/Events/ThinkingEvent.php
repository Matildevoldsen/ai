<?php

namespace Prism\Prism\Streaming\Events;

final class ThinkingEvent extends StreamEvent
{
    public function __construct(
        public readonly string $id,
        public readonly int $timestamp,
        public readonly string $delta,
        public readonly ?string $reasoningId = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ['type' => 'thinking_delta', 'id' => $this->id, 'reasoning_id' => $this->reasoningId, 'delta' => $this->delta, 'timestamp' => $this->timestamp];
    }
}
