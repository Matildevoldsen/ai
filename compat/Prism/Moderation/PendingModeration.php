<?php

namespace Prism\Prism\Moderation;

use Illuminate\Support\Facades\Http;

final class PendingModeration
{
    public function __construct(
        private string $provider,
        private string $model,
        private string $input = '',
    ) {}

    public function using(string $provider, string $model): self
    {
        $clone = clone $this;
        $clone->provider = $provider;
        $clone->model = $model;

        return $clone;
    }

    public function withInput(string $input): self
    {
        $clone = clone $this;
        $clone->input = $input;

        return $clone;
    }

    public function asModeration(): Response
    {
        $baseUrl = (string) config('ai.providers.openai.url', 'https://api.openai.com/v1');
        $apiKey = (string) config('ai.providers.openai.key', config('services.openai.api_key', ''));

        $payload = Http::baseUrl(rtrim($baseUrl, '/'))
            ->withToken($apiKey)
            ->post('moderations', [
                'model' => $this->model,
                'input' => $this->input,
            ])
            ->throw()
            ->json();

        $results = [];

        foreach ((array) ($payload['results'] ?? []) as $item) {
            $results[] = new Result(
                categories: array_map(
                    static fn (mixed $value): bool => (bool) $value,
                    (array) ($item['categories'] ?? []),
                ),
                categoryScores: array_map(
                    static fn (mixed $value): float => (float) $value,
                    (array) ($item['category_scores'] ?? []),
                ),
            );
        }

        return new Response($results);
    }
}
