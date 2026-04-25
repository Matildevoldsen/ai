<?php

namespace Prism\Prism\Streaming\Events;

final class ArtifactEvent extends StreamEvent
{
    /**
     * @param  array<string, mixed>  $artifact
     */
    public function __construct(
        public readonly string $id,
        public readonly array $artifact,
        public readonly int $timestamp,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ['type' => 'artifact', 'id' => $this->id, 'artifact' => $this->artifact, 'timestamp' => $this->timestamp];
    }
}
