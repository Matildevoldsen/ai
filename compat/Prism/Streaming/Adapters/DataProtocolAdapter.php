<?php

namespace Prism\Prism\Streaming\Adapters;

use Generator;
use Illuminate\Support\Collection;
use Prism\Prism\Streaming\Events\ErrorEvent;
use Prism\Prism\Streaming\Events\StreamEvent;
use Prism\Prism\Streaming\Events\StreamEndEvent;
use Prism\Prism\Streaming\Events\TextCompleteEvent;
use Prism\Prism\Streaming\Events\TextDeltaEvent;
use Prism\Prism\Streaming\Events\TextStartEvent;
use Prism\Prism\Streaming\Events\ThinkingCompleteEvent;
use Prism\Prism\Streaming\Events\ThinkingEvent;
use Prism\Prism\Streaming\Events\ThinkingStartEvent;
use Prism\Prism\Streaming\Events\ToolCallEvent;
use Prism\Prism\Streaming\Events\ToolResultEvent;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class DataProtocolAdapter
{
    public function __invoke(Generator $events, mixed $request = null, ?callable $callback = null): StreamedResponse
    {
        return response()->stream(function () use ($events, $request, $callback) {
            $collected = collect();

            foreach ($events as $event) {
                if (! $event instanceof StreamEvent) {
                    continue;
                }

                $collected->push($event);
                $payload = $this->toVercelPayload($event);

                if ($payload !== null) {
                    echo 'data: '.json_encode($payload)."\n\n";
                    flush();
                }
            }

            echo "data: [DONE]\n\n";
            flush();

            if ($callback !== null) {
                $callback($request, $collected);
            }
        }, headers: [
            'Cache-Control' => 'no-cache, no-transform',
            'Content-Type' => 'text/event-stream',
            'x-vercel-ai-ui-message-stream' => 'v1',
        ]);
    }

    /**
     * @return array<string, mixed>|null
     */
    private function toVercelPayload(StreamEvent $event): ?array
    {
        return match (true) {
            $event instanceof TextStartEvent => ['type' => 'text-start', 'id' => $event->id],
            $event instanceof TextDeltaEvent => ['type' => 'text-delta', 'id' => $event->id, 'delta' => $event->delta],
            $event instanceof TextCompleteEvent => ['type' => 'text-end', 'id' => $event->id],
            $event instanceof ThinkingStartEvent => ['type' => 'reasoning-start', 'id' => $event->id],
            $event instanceof ThinkingEvent => ['type' => 'reasoning-delta', 'id' => $event->id, 'delta' => $event->delta],
            $event instanceof ThinkingCompleteEvent => ['type' => 'reasoning-end', 'id' => $event->id],
            $event instanceof ToolCallEvent => ['type' => 'tool-input-available', 'toolCallId' => $event->toolCall->id, 'toolName' => $event->toolCall->name, 'input' => $event->toolCall->arguments],
            $event instanceof ToolResultEvent => ['type' => 'tool-output-available', 'toolCallId' => $event->toolResult->toolCallId, 'output' => $event->toolResult->result],
            $event instanceof ErrorEvent => ['type' => 'error', 'errorText' => $event->message],
            $event instanceof StreamEndEvent => ['type' => 'finish'],
            default => null,
        };
    }
}
