<?php

namespace Prism\Prism\Text;

use Closure;
use Generator;
use Prism\Prism\Enums\Provider;
use Prism\Prism\Enums\ToolChoice;
use Prism\Prism\Tool;
use Prism\Prism\ValueObjects\Messages\SystemMessage;

class PendingRequest extends Request
{
    public function using(Provider|string $provider, string $model): self
    {
        $this->provider = $provider;
        $this->model = $model;

        return $this;
    }

    public function withSystemPrompt(string|SystemMessage $prompt): self
    {
        $this->systemPrompts[] = is_string($prompt) ? new SystemMessage($prompt) : $prompt;

        return $this;
    }

    /**
     * @param  array<int, string|SystemMessage>  $prompts
     */
    public function withSystemPrompts(array $prompts): self
    {
        $this->systemPrompts = array_map(
            static fn (string|SystemMessage $prompt): SystemMessage => is_string($prompt) ? new SystemMessage($prompt) : $prompt,
            $prompts,
        );

        return $this;
    }

    /**
     * @param  array<int, mixed>  $attachments
     */
    public function withPrompt(string $prompt, array $attachments = []): self
    {
        $this->prompt = $prompt;
        $this->messages[] = new \Prism\Prism\ValueObjects\Messages\UserMessage($prompt, $attachments);

        return $this;
    }

    /**
     * @param  array<int, object>  $messages
     */
    public function withMessages(array $messages): self
    {
        $this->messages = $messages;

        return $this;
    }

    public function addMessage(object $message): static
    {
        $this->messages[] = $message;

        return $this;
    }

    public function withMaxSteps(int $maxSteps): self
    {
        $this->maxSteps = $maxSteps;

        return $this;
    }

    public function withMaxTokens(int $maxTokens): self
    {
        $this->maxTokens = $maxTokens;

        return $this;
    }

    public function withTemperature(float $temperature): self
    {
        $this->temperature = $temperature;

        return $this;
    }

    public function withTopP(float $topP): self
    {
        $this->topP = $topP;

        return $this;
    }

    /**
     * @param  array<int, Tool>  $tools
     */
    public function withTools(array $tools): self
    {
        $this->tools = $tools;

        return $this;
    }

    /**
     * @param  array<int, mixed>  $providerTools
     */
    public function withProviderTools(array $providerTools): self
    {
        $this->providerTools = $providerTools;

        return $this;
    }

    public function withToolChoice(ToolChoice|string|null $toolChoice): self
    {
        $this->toolChoice = $toolChoice;

        return $this;
    }

    /**
     * @param  array<string, mixed>  $providerOptions
     */
    public function withProviderOptions(array $providerOptions): self
    {
        $this->providerOptions = $providerOptions;

        return $this;
    }

    /**
     * @param  array<string, mixed>  $clientOptions
     */
    public function withClientOptions(array $clientOptions): self
    {
        $this->clientOptions = $clientOptions;

        return $this;
    }

    public function whenProvider(Provider|string $provider, Closure $callback): self
    {
        $current = $this->provider instanceof Provider ? $this->provider->value : $this->provider;
        $target = $provider instanceof Provider ? $provider->value : $provider;

        $result = $current === $target ? $callback(clone $this) : $this;

        return $result instanceof self ? $result : $this;
    }

    public function toRequest(): Request
    {
        return new Request(
            provider: $this->provider,
            model: $this->model,
            maxSteps: $this->maxSteps,
            systemPrompts: $this->systemPrompts,
            prompt: $this->prompt,
            messages: $this->messages,
            maxTokens: $this->maxTokens,
            temperature: $this->temperature,
            topP: $this->topP,
            tools: $this->tools,
            clientOptions: $this->clientOptions,
            clientRetry: $this->clientRetry,
            toolChoice: $this->toolChoice,
            providerOptions: $this->providerOptions,
            providerTools: $this->providerTools,
            additionalContent: $this->additionalContent,
        );
    }

    public function asText(?callable $callback = null): Response
    {
        $response = \Prism\Prism\Support\TextExecutor::make()->text($this);

        if ($callback !== null) {
            $callback($response);
        }

        return $response;
    }

    /**
     * @return Generator<int, object>
     */
    public function asStream(): Generator
    {
        return \Prism\Prism\Support\TextExecutor::make()->stream($this);
    }
}
