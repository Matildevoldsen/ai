<?php

namespace Prism\Prism\Streaming\Events;

final class TextCompleteEvent extends StreamEvent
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
        return ['type' => 'text_complete', 'id' => $this->id, 'message_id' => $this->messageId, 'timestamp' => $this->timestamp];
    }
}
