<?php

namespace Prism\Prism\Streaming\Events;

final class StreamStartEvent extends StreamEvent
{
    /**
     * @param  array<string, mixed>  $metadata
     */
    public function __construct(
        public readonly string $id,
        public readonly int $timestamp,
        public readonly string $model,
        public readonly string $provider,
        public readonly array $metadata = [],
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'type' => 'stream_start',
            'id' => $this->id,
            'model' => $this->model,
            'provider' => $this->provider,
            'metadata' => $this->metadata,
            'timestamp' => $this->timestamp,
            'invocation_id' => $this->invocationId,
        ];
    }
}
