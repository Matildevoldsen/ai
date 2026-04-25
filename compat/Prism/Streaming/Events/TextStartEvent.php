<?php

namespace Prism\Prism\Streaming\Events;

final class TextStartEvent extends StreamEvent
{
    public function __construct(
        public readonly string $id,
        public readonly int $timestamp,
        public readonly ?string $messageId = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ['type' => 'text_start', 'id' => $this->id, 'message_id' => $this->messageId, 'timestamp' => $this->timestamp];
    }
}
