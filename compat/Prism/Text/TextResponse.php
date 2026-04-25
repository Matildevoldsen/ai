<?php

namespace Prism\Prism\Text;

use Illuminate\Support\Collection;
use Prism\Prism\Enums\FinishReason;
use Prism\Prism\ValueObjects\Meta;
use Prism\Prism\ValueObjects\Usage;

class TextResponse extends Response
{
    public function __construct(
        public readonly string $text,
        public readonly ?Usage $usage = null,
        public readonly ?ResponseMeta $meta = null,
    ) {
        parent::__construct(
            steps: collect(),
            text: $text,
            finishReason: FinishReason::Stop,
            toolCalls: [],
            toolResults: [],
            usage: $usage ?? new Usage(0, 0),
            meta: $meta === null ? new Meta : new Meta(model: $meta->model),
            messages: new Collection,
            additionalContent: [],
        );
    }
}
