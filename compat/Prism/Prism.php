<?php

namespace Prism\Prism;

use Prism\Prism\Facades\Prism as PrismFacade;

final class Prism
{
    public static function text(): Text\PendingRequest
    {
        return PrismFacade::text();
    }

    public static function structured(): Structured\PendingStructuredRequest
    {
        return PrismFacade::structured();
    }

    public static function image(): Image\PendingImageGeneration
    {
        return PrismFacade::image();
    }

    public static function moderation(): Moderation\PendingModeration
    {
        return PrismFacade::moderation();
    }
}
