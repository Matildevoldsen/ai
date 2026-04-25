<?php

namespace Prism\Prism\Support;

use Generator;
use Laravel\Ai\Streaming\Events\Error;
use Laravel\Ai\Streaming\Events\ReasoningDelta;
use Laravel\Ai\Streaming\Events\ReasoningEnd;
use Laravel\Ai\Streaming\Events\ReasoningStart;
use Laravel\Ai\Streaming\Events\StreamEnd;
use Laravel\Ai\Streaming\Events\StreamStart;
use Laravel\Ai\Streaming\Events\TextDelta;
use Laravel\Ai\Streaming\Events\TextEnd;
use Laravel\Ai\Streaming\Events\TextStart;
use Laravel\Ai\Streaming\Events\ToolCall as LaravelToolCall;
use Laravel\Ai\Streaming\Events\ToolResult as LaravelToolResult;
use Prism\Prism\Enums\FinishReason;
use Prism\Prism\Text\PendingRequest;
use Prism\Prism\Text\ResponseMeta;
use Prism\Prism\Text\TextResponse;
use Prism\Prism\ValueObjects\ToolCall;
use Prism\Prism\ValueObjects\ToolResult;
use Prism\Prism\ValueObjects\Usage;
use Prism\Prism\Streaming\Events\ErrorEvent;
use Prism\Prism\Streaming\Events\StreamEndEvent;
use Prism\Prism\Streaming\Events\StreamStartEvent;
use Prism\Prism\Streaming\Events\TextCompleteEvent;
use Prism\Prism\Streaming\Events\TextDeltaEvent;
use Prism\Prism\Streaming\Events\TextStartEvent;
use Prism\Prism\Streaming\Events\ThinkingCompleteEvent;
use Prism\Prism\Streaming\Events\ThinkingEvent;
use Prism\Prism\Streaming\Events\ThinkingStartEvent;
use Prism\Prism\Streaming\Events\ToolCallEvent;
use Prism\Prism\Streaming\Events\ToolResultEvent;

final class TextExecutor
{
    private function __construct(
        private readonly MessageMapper $messages,
    ) {}

    public static function make(): self
    {
        return new self(new MessageMapper());
    }

    public function text(PendingRequest $request): TextResponse
    {
        $response = $this->agent($request)->prompt(
            prompt: '',
            provider: ProviderResolver::toLaravelAi($request->provider()),
            model: $request->model(),
            timeout: (int) ($request->clientOptions()['timeout'] ?? 60),
        );

        return new TextResponse(
            text: $response->text,
            usage: $this->usage($response->usage),
            meta: new ResponseMeta($request->model()),
        );
    }

    /**
     * @return Generator<int, object>
     */
    public function stream(PendingRequest $request): Generator
    {
        $response = $this->agent($request)->stream(
            prompt: '',
            provider: ProviderResolver::toLaravelAi($request->provider()),
            model: $request->model(),
            timeout: (int) ($request->clientOptions()['timeout'] ?? 60),
        );

        foreach ($response as $event) {
            yield $this->mapEvent($event);
        }
    }

    private function agent(PendingRequest $request): ChatAgent
    {
        $instructions = implode("\n\n", array_map(
            static fn (object $prompt): string => (string) ($prompt->content ?? ''),
            $request->systemPrompts(),
        ));

        return new ChatAgent(
            instructions: $instructions,
            messages: $this->messages->toLaravelAi($request->messages()),
            tools: array_map(
                static fn (\Prism\Prism\Tool $tool): LaravelAiToolBridge => new LaravelAiToolBridge($tool),
                $request->tools(),
            ),
            provider: ProviderResolver::toLaravelAi($request->provider()),
            model: $request->model(),
            providerOptions: [ProviderResolver::key($request->provider()) => (array) $request->providerOptions()],
        );
    }

    private function mapEvent(object $event): object
    {
        return match (true) {
            $event instanceof StreamStart => new StreamStartEvent($event->id, $event->timestamp, $event->model, $event->provider),
            $event instanceof TextStart => new TextStartEvent($event->messageId, $event->timestamp, $event->messageId),
            $event instanceof TextDelta => new TextDeltaEvent($event->messageId, $event->timestamp, $event->delta, $event->messageId),
            $event instanceof TextEnd => new TextCompleteEvent($event->messageId, $event->timestamp, $event->messageId),
            $event instanceof ReasoningStart => new ThinkingStartEvent($event->reasoningId, $event->timestamp, $event->reasoningId),
            $event instanceof ReasoningDelta => new ThinkingEvent($event->reasoningId, $event->timestamp, $event->delta, $event->reasoningId),
            $event instanceof ReasoningEnd => new ThinkingCompleteEvent($event->reasoningId, $event->timestamp, $event->reasoningId),
            $event instanceof LaravelToolCall => new ToolCallEvent(
                id: $event->toolCall->id,
                toolCall: new ToolCall($event->toolCall->id, $event->toolCall->name, $event->toolCall->arguments, $event->toolCall->resultId),
                timestamp: $event->timestamp,
            ),
            $event instanceof LaravelToolResult => new ToolResultEvent(
                id: $event->toolResult->id,
                toolResult: new ToolResult($event->toolResult->id, $event->toolResult->name, $event->toolResult->arguments, $event->toolResult->result),
                timestamp: $event->timestamp,
                successful: $event->successful,
                error: $event->error,
            ),
            $event instanceof Error => new ErrorEvent($event->id, $event->message, $event->type, $event->recoverable, $event->timestamp),
            $event instanceof StreamEnd => new StreamEndEvent(
                id: $event->id,
                timestamp: $event->timestamp,
                finishReason: FinishReason::tryFrom($event->reason) ?? FinishReason::Unknown,
                usage: $this->usage($event->usage),
            ),
            default => $event,
        };
    }

    private function usage(?\Laravel\Ai\Responses\Data\Usage $usage): ?Usage
    {
        if ($usage === null) {
            return null;
        }

        return new Usage(
            promptTokens: $usage->promptTokens,
            completionTokens: $usage->completionTokens,
            cacheWriteInputTokens: $usage->cacheWriteInputTokens,
            cacheReadInputTokens: $usage->cacheReadInputTokens,
            thoughtTokens: $usage->reasoningTokens,
        );
    }
}
