<?php

namespace Prism\Prism\Providers\OpenAI;

use Illuminate\Http\Client\PendingRequest;

class OpenAI
{
    protected function client(array $options = [], array $retry = [], ?string $deployment = null): PendingRequest
    {
        return \Illuminate\Support\Facades\Http::withOptions($options)
            ->retry($retry['times'] ?? 0, $retry['sleep'] ?? 0);
    }
}
