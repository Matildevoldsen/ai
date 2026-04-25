<?php

namespace Prism\Prism\Facades;

use Prism\Prism\Image\PendingImageGeneration;
use Prism\Prism\Moderation\PendingModeration;
use Prism\Prism\Structured\PendingStructuredRequest;
use Prism\Prism\Text\PendingRequest;

final class Prism
{
    public static function text(): PendingRequest
    {
        return new PendingRequest(provider: 'openai', model: '');
    }

    public static function structured(): PendingStructuredRequest
    {
        return new PendingStructuredRequest(provider: 'openai', model: '');
    }

    public static function image(): PendingImageGeneration
    {
        return new PendingImageGeneration(provider: 'openai', model: '');
    }

    public static function moderation(): PendingModeration
    {
        return new PendingModeration(provider: 'openai', model: '');
    }
}
