<?php

namespace Prism\Prism\Support;

use Illuminate\Support\Collection;
use Laravel\Ai\Files\Image as LaravelAiImage;
use Laravel\Ai\Messages\AssistantMessage as LaravelAssistantMessage;
use Laravel\Ai\Messages\ToolResultMessage as LaravelToolResultMessage;
use Laravel\Ai\Messages\UserMessage as LaravelUserMessage;
use Laravel\Ai\Responses\Data\ToolResult as LaravelToolResult;
use Prism\Prism\Contracts\Message;
use Prism\Prism\ValueObjects\Media\Image;
use Prism\Prism\ValueObjects\Messages\AssistantMessage;
use Prism\Prism\ValueObjects\Messages\ToolResultMessage;
use Prism\Prism\ValueObjects\Messages\UserMessage;

final class MessageMapper
{
    /**
     * @param  array<int, Message>  $messages
     * @return array<int, object>
     */
    public function toLaravelAi(array $messages): array
    {
        return array_values(array_filter(array_map(
            fn (Message $message): ?object => $this->mapMessage($message),
            $messages,
        )));
    }

    private function mapMessage(Message $message): ?object
    {
        return match (true) {
            $message instanceof UserMessage => new LaravelUserMessage(
                $message->text(),
                $this->mapAttachments($message->additionalContent),
            ),
            $message instanceof AssistantMessage => new LaravelAssistantMessage(
                $message->content,
                collect(),
            ),
            $message instanceof ToolResultMessage => new LaravelToolResultMessage(
                $this->mapToolResults($message->toolResults),
            ),
            default => null,
        };
    }

    /**
     * @param  array<int, mixed>  $additionalContent
     * @return array<int, object>
     */
    private function mapAttachments(array $additionalContent): array
    {
        $attachments = [];

        foreach ($additionalContent as $item) {
            if (! $item instanceof Image) {
                continue;
            }

            if (is_string($item->path) && $item->path !== '') {
                $attachments[] = LaravelAiImage::fromPath($item->path, $item->mimeType);
                continue;
            }

            if (is_string($item->base64) && $item->base64 !== '') {
                $attachments[] = LaravelAiImage::fromBase64($item->base64, $item->mimeType);
            }
        }

        return $attachments;
    }

    /**
     * @param  array<int, mixed>  $toolResults
     * @return Collection<int, LaravelToolResult>
     */
    private function mapToolResults(array $toolResults): Collection
    {
        return collect($toolResults)
            ->map(fn (mixed $result): ?LaravelToolResult => is_object($result)
                ? new LaravelToolResult(
                    id: is_string($result->toolCallId ?? null) ? $result->toolCallId : (is_string($result->id ?? null) ? $result->id : ''),
                    name: is_string($result->toolName ?? null) ? $result->toolName : (is_string($result->name ?? null) ? $result->name : ''),
                    arguments: (array) ($result->arguments ?? []),
                    result: $result->result ?? null,
                    resultId: is_string($result->resultId ?? null) ? $result->resultId : null,
                )
                : null)
            ->filter()
            ->values();
    }
}
