<?php

namespace Prism\Prism\Streaming\Events;

use Prism\Prism\Enums\FinishReason;
use Prism\Prism\ValueObjects\Usage;

final class StreamEndEvent extends StreamEvent
{
    /**
     * @param  array<int, mixed>|null  $citations
     * @param  array<string, mixed>|null  $additionalContent
     */
    public function __construct(
        public readonly string $id,
        public readonly int $timestamp,
        public readonly FinishReason $finishReason,
        public readonly ?Usage $usage = null,
        public readonly ?array $citations = null,
        public readonly ?array $additionalContent = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'type' => 'stream_end',
            'id' => $this->id,
            'timestamp' => $this->timestamp,
            'finish_reason' => $this->finishReason->value,
            'usage' => $this->usage?->toArray(),
            'citations' => $this->citations,
            'additional_content' => $this->additionalContent,
        ];
    }
}
