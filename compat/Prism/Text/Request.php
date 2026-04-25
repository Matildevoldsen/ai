<?php

namespace Prism\Prism\Text;

use Prism\Prism\Enums\Provider;
use Prism\Prism\Enums\ToolChoice;
use Prism\Prism\Tool;

class Request
{
    protected Provider|string $provider = '';

    protected string $model = '';

    protected int $maxSteps = 1;

    /**
     * @var array<int, object>
     */
    protected array $systemPrompts = [];

    protected ?string $prompt = null;

    /**
     * @var array<int, object>
     */
    protected array $messages = [];

    protected ?int $maxTokens = null;

    protected ?float $temperature = null;

    protected ?float $topP = null;

    /**
     * @var array<int, Tool>
     */
    protected array $tools = [];

    /**
     * @var array<string, mixed>
     */
    protected array $clientOptions = [];

    /**
     * @var array<int, int>
     */
    protected array $clientRetry = [0];

    protected ToolChoice|string|null $toolChoice = null;

    /**
     * @var array<string, mixed>
     */
    protected array $providerOptions = [];

    /**
     * @var array<int, mixed>
     */
    protected array $providerTools = [];

    /**
     * @var array<int, mixed>
     */
    protected array $additionalContent = [];

    /**
     * @param  array<int, object>  $systemPrompts
     * @param  array<int, object>  $messages
     * @param  array<int, Tool>  $tools
     * @param  array<string, mixed>  $clientOptions
     * @param  array<int, int>  $clientRetry
     * @param  array<string, mixed>  $providerOptions
     * @param  array<int, mixed>  $providerTools
     * @param  array<int, mixed>  $additionalContent
     */
    public function __construct(
        Provider|string $provider = '',
        string $model = '',
        int $maxSteps = 1,
        array $systemPrompts = [],
        ?string $prompt = null,
        array $messages = [],
        ?int $maxTokens = null,
        ?float $temperature = null,
        ?float $topP = null,
        array $tools = [],
        array $clientOptions = [],
        array $clientRetry = [0],
        ToolChoice|string|null $toolChoice = null,
        array $providerOptions = [],
        array $providerTools = [],
        array $additionalContent = [],
    ) {
        $this->provider = $provider;
        $this->model = $model;
        $this->maxSteps = $maxSteps;
        $this->systemPrompts = $systemPrompts;
        $this->prompt = $prompt;
        $this->messages = $messages;
        $this->maxTokens = $maxTokens;
        $this->temperature = $temperature;
        $this->topP = $topP;
        $this->tools = $tools;
        $this->clientOptions = $clientOptions;
        $this->clientRetry = $clientRetry;
        $this->toolChoice = $toolChoice;
        $this->providerOptions = $providerOptions;
        $this->providerTools = $providerTools;
        $this->additionalContent = $additionalContent;
    }

    public function provider(): Provider|string
    {
        return $this->provider;
    }

    public function model(): string
    {
        return $this->model;
    }

    public function maxSteps(): int
    {
        return $this->maxSteps;
    }

    public function prompt(): ?string
    {
        return $this->prompt;
    }

    public function maxTokens(): ?int
    {
        return $this->maxTokens;
    }

    public function temperature(): ?float
    {
        return $this->temperature;
    }

    public function topP(): ?float
    {
        return $this->topP;
    }

    public function toolChoice(): ToolChoice|string|null
    {
        return $this->toolChoice;
    }

    public function clientOptions(): array
    {
        return $this->clientOptions;
    }

    public function clientRetry(): array
    {
        return $this->clientRetry;
    }

    public function systemPrompts(): array
    {
        return $this->systemPrompts;
    }

    public function messages(): array
    {
        return $this->messages;
    }

    public function tools(): array
    {
        return $this->tools;
    }

    public function providerTools(): array
    {
        return $this->providerTools;
    }

    public function additionalContent(): array
    {
        return $this->additionalContent;
    }

    public function providerOptions(?string $key = null): mixed
    {
        if ($key === null) {
            return $this->providerOptions;
        }

        return $this->providerOptions[$key] ?? null;
    }

    public function addMessage(object $message): static
    {
        $this->messages[] = $message;

        return $this;
    }
}
