<?php

namespace Prism\Prism\Support;

use Laravel\Ai\Promptable;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasProviderOptions;
use Laravel\Ai\Providers\Tools\ProviderTool;

final class ChatAgent implements Agent, Conversational, HasProviderOptions, HasTools
{
    use Promptable;

    /**
     * @param  iterable<int, Message>  $messages
     * @param  iterable<int, Tool|ProviderTool>  $tools
     * @param  array<string, array<string, mixed>>  $providerOptions
     */
    public function __construct(
        private readonly string $instructions,
        private readonly iterable $messages,
        private readonly iterable $tools,
        private readonly Lab|string $provider,
        private readonly string $model,
        private readonly array $providerOptions = [],
    ) {}

    public function instructions(): string
    {
        return $this->instructions;
    }

    /**
     * @return iterable<int, Message>
     */
    public function messages(): iterable
    {
        return $this->messages;
    }

    /**
     * @return iterable<int, Tool|ProviderTool>
     */
    public function tools(): iterable
    {
        return $this->tools;
    }

    public function provider(): Lab|string
    {
        return $this->provider;
    }

    public function model(): string
    {
        return $this->model;
    }

    public function providerOptions(Lab|string $provider): array
    {
        $key = $provider instanceof Lab ? $provider->value : (string) $provider;

        return $this->providerOptions[$key] ?? [];
    }
}
