<?php

namespace Prism\Prism\Text;

use Illuminate\Support\Collection;
use Prism\Prism\Enums\FinishReason;
use Prism\Prism\ValueObjects\Meta;
use Prism\Prism\ValueObjects\Usage;

class Response
{
    /**
     * @param  array<int, object>  $toolCalls
     * @param  array<int, object>  $toolResults
     * @param  array<int, mixed>  $additionalContent
     */
    public function __construct(
        public readonly Collection $steps,
        public readonly string $text,
        public readonly FinishReason $finishReason,
        public readonly array $toolCalls,
        public readonly array $toolResults,
        public readonly Usage $usage,
        public readonly Meta $meta,
        public readonly Collection $messages,
        public readonly array $additionalContent = [],
    ) {}
}
