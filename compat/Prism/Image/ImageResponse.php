<?php

namespace Prism\Prism\Image;

use Prism\Prism\Text\ResponseMeta;
use Prism\Prism\ValueObjects\Usage;

final class ImageResponse
{
    /**
     * @param  array<int, GeneratedImage>  $images
     */
    public function __construct(
        public readonly array $images,
        public readonly ?Usage $usage = null,
        public readonly ?ResponseMeta $meta = null,
    ) {}

    public function firstImage(): ?GeneratedImage
    {
        return $this->images[0] ?? null;
    }
}
