<?php

namespace Prism\Prism\Moderation;

final class Response
{
    /**
     * @param  array<int, Result>  $results
     */
    public function __construct(
        public readonly array $results,
    ) {}

    public function isFlagged(): bool
    {
        foreach ($this->results as $result) {
            if (in_array(true, $result->categories, true)) {
                return true;
            }
        }

        return false;
    }
}
