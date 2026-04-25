<?php

namespace Prism\Prism\ValueObjects\Messages;

use Prism\Prism\Contracts\Message;

final class UserMessage implements Message
{
    /**
     * @param  array<int, mixed>  $additionalContent
     * @param  array<string, mixed>  $additionalAttributes
     */
    public function __construct(
        public readonly string $content,
        public readonly array $additionalContent = [],
        public readonly array $additionalAttributes = [],
    ) {}

    public function role(): string
    {
        return 'user';
    }

    public function text(): string
    {
        return $this->content;
    }
}
