<?php

namespace Prism\Prism\Streaming\Events;

final class TextDeltaEvent extends StreamEvent
{
    public function __construct(
        public readonly string $id,
        public readonly int $timestamp,
        public readonly string $delta,
        public readonly ?string $messageId = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ['type' => 'text_delta', 'id' => $this->id, 'message_id' => $this->messageId, 'delta' => $this->delta, 'timestamp' => $this->timestamp];
    }
}
