<?php

namespace Prism\Prism\Image;

use Laravel\Ai\Image as LaravelAiImage;
use Prism\Prism\ValueObjects\Media\Image;

final class PendingImageGeneration
{
    /**
     * @param  array<string, mixed>  $clientOptions
     * @param  array<string, mixed>  $providerOptions
     * @param  array<int, Image>  $attachments
     */
    public function __construct(
        private string $provider,
        private string $model,
        private string $prompt = '',
        private array $clientOptions = [],
        private array $providerOptions = [],
        private array $attachments = [],
    ) {}

    public function using(string $provider, string $model): self
    {
        $clone = clone $this;
        $clone->provider = $provider;
        $clone->model = $model;

        return $clone;
    }

    public function withPrompt(string $prompt, array $attachments = []): self
    {
        $clone = clone $this;
        $clone->prompt = $prompt;
        $clone->attachments = $attachments;

        return $clone;
    }

    public function withClientOptions(array $clientOptions): self
    {
        $clone = clone $this;
        $clone->clientOptions = $clientOptions;

        return $clone;
    }

    public function withProviderOptions(array $providerOptions): self
    {
        $clone = clone $this;
        $clone->providerOptions = $providerOptions;

        return $clone;
    }

    public function generate(): ImageResponse
    {
        $request = LaravelAiImage::of($this->prompt)->attachments(array_map(
            static fn (Image $image): object => is_string($image->path) && $image->path !== ''
                ? \Laravel\Ai\Files\Image::fromPath($image->path, $image->mimeType)
                : \Laravel\Ai\Files\Image::fromBase64((string) $image->base64, $image->mimeType),
            $this->attachments,
        ));

        if (is_string($this->providerOptions['size'] ?? null)) {
            $request->size($this->providerOptions['size']);
        }

        if (is_string($this->providerOptions['quality'] ?? null)) {
            $request->quality($this->providerOptions['quality']);
        }

        if (is_int($this->clientOptions['timeout'] ?? null)) {
            $request->timeout($this->clientOptions['timeout']);
        }

        $response = $request->generate(
            provider: \Prism\Prism\Support\ProviderResolver::toLaravelAi($this->provider),
            model: $this->model,
        );

        $image = $response->firstImage();

        return new ImageResponse(
            images: [
                new GeneratedImage(
                    url: null,
                    base64: $image->image,
                    mimeType: $image->mime,
                ),
            ],
            usage: new \Prism\Prism\ValueObjects\Usage(
                promptTokens: $response->usage->promptTokens,
                completionTokens: $response->usage->completionTokens,
            ),
            meta: new \Prism\Prism\Text\ResponseMeta($this->model),
        );
    }
}
