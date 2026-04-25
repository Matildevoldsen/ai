<?php

namespace Prism\Prism\ValueObjects\Media;

final class Image
{
    private function __construct(
        public readonly ?string $path = null,
        public readonly ?string $base64 = null,
        public readonly ?string $mimeType = null,
    ) {}

    public static function fromLocalPath(string $path, ?string $mimeType = null): self
    {
        return new self(path: $path, mimeType: $mimeType);
    }

    public static function fromBase64(string $base64, ?string $mimeType = null): self
    {
        return new self(base64: $base64, mimeType: $mimeType);
    }
}
