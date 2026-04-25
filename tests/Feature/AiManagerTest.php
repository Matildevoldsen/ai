<?php

use Laravel\Ai\Ai;
use Laravel\Ai\Providers\CerebrasProvider;
use Laravel\Ai\Providers\FireworksProvider;
use Laravel\Ai\Providers\OpenAiProvider;

test('can get an openai provider instance', function () {
    expect(Ai::textProvider('openai'))->toBeInstanceOf(OpenAiProvider::class);
});

test('can get a fireworks provider instance', function () {
    expect(Ai::textProvider('fireworks'))->toBeInstanceOf(FireworksProvider::class);
});

test('can get a cerebras provider instance', function () {
    expect(Ai::textProvider('cerebras'))->toBeInstanceOf(CerebrasProvider::class);
});

test('provider type is ensured', function () {
    Ai::audioProvider('anthropic');
})->throws(LogicException::class);
