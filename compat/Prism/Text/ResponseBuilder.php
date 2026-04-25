<?php

namespace Prism\Prism\Text;

use Illuminate\Support\Collection;
use Prism\Prism\Enums\FinishReason;
use Prism\Prism\ValueObjects\Meta;
use Prism\Prism\ValueObjects\Usage;

final class ResponseBuilder
{
    /**
     * @var Collection<int, Step>
     */
    public Collection $steps;

    public function __construct()
    {
        $this->steps = collect();
    }

    public function addStep(Step $step): void
    {
        $this->steps->push($step);
    }

    public function toResponse(): Response
    {
        /** @var Step|null $last */
        $last = $this->steps->last();

        return new Response(
            steps: $this->steps,
            text: $this->steps->pluck('text')->implode(''),
            finishReason: $last?->finishReason ?? FinishReason::Stop,
            toolCalls: $this->steps->flatMap(fn (Step $step): array => $step->toolCalls)->values()->all(),
            toolResults: $this->steps->flatMap(fn (Step $step): array => $step->toolResults)->values()->all(),
            usage: $last?->usage ?? new Usage(0, 0),
            meta: $last?->meta ?? new Meta,
            messages: collect($last?->messages ?? []),
            additionalContent: $last?->additionalContent ?? [],
        );
    }
}
