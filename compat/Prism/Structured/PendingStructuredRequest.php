<?php

namespace Prism\Prism\Structured;

use Prism\Prism\Schema\ObjectSchema;
use Prism\Prism\ValueObjects\Messages\SystemMessage;

final class PendingStructuredRequest
{
    /**
     * @param  array<int, object>  $systemPrompts
     * @param  array<int, object>  $messages
     * @param  array<string, mixed>  $providerOptions
     * @param  array<string, mixed>  $clientOptions
     */
    public function __construct(
        private string $provider,
        private string $model,
        private array $systemPrompts = [],
        private array $messages = [],
        private ?ObjectSchema $schema = null,
        private array $providerOptions = [],
        private array $clientOptions = [],
    ) {}

    public function using(string $provider, string $model): self
    {
        $clone = clone $this;
        $clone->provider = $provider;
        $clone->model = $model;

        return $clone;
    }

    public function withSchema(ObjectSchema $schema): self
    {
        $clone = clone $this;
        $clone->schema = $schema;

        return $clone;
    }

    public function withSystemPrompt(string|SystemMessage $prompt): self
    {
        $clone = clone $this;
        $clone->systemPrompts[] = is_string($prompt) ? new SystemMessage($prompt) : $prompt;

        return $clone;
    }

    public function withPrompt(string $prompt, array $attachments = []): self
    {
        $clone = clone $this;
        $clone->messages[] = new \Prism\Prism\ValueObjects\Messages\UserMessage($prompt, $attachments);

        return $clone;
    }

    public function withProviderOptions(array $providerOptions): self
    {
        $clone = clone $this;
        $clone->providerOptions = $providerOptions;

        return $clone;
    }

    public function withClientOptions(array $clientOptions): self
    {
        $clone = clone $this;
        $clone->clientOptions = $clientOptions;

        return $clone;
    }

    public function asStructured(): \Prism\Prism\Text\StructuredResponse
    {
        if (! $this->schema instanceof ObjectSchema) {
            throw new \RuntimeException('Structured requests require a schema.');
        }

        return \Prism\Prism\Support\StructuredExecutor::make()->execute(
            provider: $this->provider,
            model: $this->model,
            systemPrompts: $this->systemPrompts,
            messages: $this->messages,
            schema: $this->schema,
            providerOptions: $this->providerOptions,
            timeout: (int) ($this->clientOptions['timeout'] ?? 60),
        );
    }
}
