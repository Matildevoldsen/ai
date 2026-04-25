<?php

namespace Prism\Prism\ValueObjects\Messages;

use Prism\Prism\Contracts\Message;

final class AssistantMessage implements Message
{
    /**
     * @param  array<int, mixed>  $toolCalls
     */
    public function __construct(
        public readonly string $content,
        public readonly array $toolCalls = [],
    ) {}

    public function role(): string
    {
        return 'assistant';
    }

    public function text(): string
    {
        return $this->content;
    }
}
