<?php

namespace Prism\Prism\Image;

final class GeneratedImage
{
    public function __construct(
        public readonly ?string $url = null,
        public readonly ?string $base64 = null,
        public readonly ?string $mimeType = null,
        public readonly ?string $revisedPrompt = null,
    ) {}

    public function hasUrl(): bool
    {
        return is_string($this->url) && $this->url !== '';
    }

    public function hasBase64(): bool
    {
        return is_string($this->base64) && $this->base64 !== '';
    }
}
