<?php

namespace Prism\Prism\ValueObjects\Messages;

use Prism\Prism\Contracts\Message;

final class SystemMessage implements Message
{
    /**
     * @param  array<string, mixed>  $providerOptions
     */
    public function __construct(
        public readonly string $content,
        public readonly array $providerOptions = [],
    ) {}

    /**
     * @param  array<string, mixed>  $providerOptions
     */
    public function withProviderOptions(array $providerOptions): self
    {
        return new self($this->content, $providerOptions);
    }

    public function role(): string
    {
        return 'system';
    }

    public function text(): string
    {
        return $this->content;
    }
}
