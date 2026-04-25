<?php

namespace Prism\Prism\Text;

use Prism\Prism\Enums\FinishReason;
use Prism\Prism\ValueObjects\Meta;
use Prism\Prism\ValueObjects\ToolResult;
use Prism\Prism\ValueObjects\Usage;

final class Step
{
    /**
     * @param  array<int, object>  $toolCalls
     * @param  array<int, ToolResult>  $toolResults
     * @param  array<int, mixed>  $providerToolCalls
     * @param  array<int, object>  $messages
     * @param  array<int, object>  $systemPrompts
     * @param  array<int, mixed>  $additionalContent
     */
    public function __construct(
        public readonly string $text,
        public readonly FinishReason $finishReason,
        public readonly array $toolCalls,
        public readonly array $toolResults,
        public readonly array $providerToolCalls,
        public readonly Usage $usage,
        public readonly Meta $meta,
        public readonly array $messages = [],
        public readonly array $systemPrompts = [],
        public readonly array $additionalContent = [],
    ) {}
}
