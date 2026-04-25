<?php

namespace Prism\Prism\Streaming\Events;

final class ErrorEvent extends StreamEvent
{
    public function __construct(
        public readonly string $id,
        public readonly string $message,
        public readonly string $errorType,
        public readonly bool $recoverable,
        public readonly int $timestamp,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'type' => 'error',
            'id' => $this->id,
            'message' => $this->message,
            'error_type' => $this->errorType,
            'recoverable' => $this->recoverable,
            'timestamp' => $this->timestamp,
        ];
    }
}
