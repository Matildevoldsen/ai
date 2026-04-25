<?php

namespace Prism\Prism\ValueObjects;

final class Usage
{
    public function __construct(
        public readonly int $promptTokens = 0,
        public readonly int $completionTokens = 0,
        public readonly int $cacheWriteInputTokens = 0,
        public readonly int $cacheReadInputTokens = 0,
        public readonly int $thoughtTokens = 0,
    ) {}

    /**
     * @return array<string, int>
     */
    public function toArray(): array
    {
        return [
            'prompt_tokens' => $this->promptTokens,
            'completion_tokens' => $this->completionTokens,
            'cache_write_tokens' => $this->cacheWriteInputTokens,
            'cache_read_tokens' => $this->cacheReadInputTokens,
            'thought_tokens' => $this->thoughtTokens,
        ];
    }
}
