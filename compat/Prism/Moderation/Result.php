<?php

namespace Prism\Prism\Moderation;

final class Result
{
    /**
     * @param  array<string, bool>  $categories
     * @param  array<string, float>  $categoryScores
     */
    public function __construct(
        public readonly array $categories,
        public readonly array $categoryScores,
    ) {}
}
