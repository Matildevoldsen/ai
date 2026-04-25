<?php

namespace Prism\Prism\Streaming\Events;

final class ProviderToolEvent extends StreamEvent
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function __construct(
        public readonly string $id,
        public readonly string $itemId,
        public readonly string $toolType,
        public readonly array $data,
        public readonly string $status,
        public readonly int $timestamp,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'type' => 'provider_tool',
            'id' => $this->id,
            'item_id' => $this->itemId,
            'tool_type' => $this->toolType,
            'data' => $this->data,
            'status' => $this->status,
            'timestamp' => $this->timestamp,
        ];
    }
}
