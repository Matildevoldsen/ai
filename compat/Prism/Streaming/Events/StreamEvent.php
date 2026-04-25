<?php

namespace Prism\Prism\Streaming\Events;

abstract class StreamEvent
{
    public ?string $invocationId = null;

    /**
     * @return array<string, mixed>
     */
    abstract public function toArray(): array;

    public function eventKey(): string
    {
        $type = $this->toArray()['type'] ?? 'unknown';

        return is_string($type) ? $type : 'unknown';
    }

    public function withInvocationId(string $invocationId): static
    {
        $this->invocationId = $invocationId;

        return $this;
    }
}
