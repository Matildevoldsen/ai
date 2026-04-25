<?php

namespace Prism\Prism\Support;

use Illuminate\JsonSchema\JsonSchemaTypeFactory;
use Laravel\Ai\StructuredAnonymousAgent;
use Prism\Prism\Schema\ObjectSchema;
use Prism\Prism\Text\ResponseMeta;
use Prism\Prism\Text\StructuredResponse;
use Prism\Prism\ValueObjects\Messages\UserMessage;

final class StructuredExecutor
{
    private function __construct(
        private readonly MessageMapper $messages,
        private readonly SchemaMapper $schemas,
    ) {}

    public static function make(): self
    {
        return new self(new MessageMapper(), new SchemaMapper());
    }

    public function execute(
        string $provider,
        string $model,
        array $systemPrompts,
        array $messages,
        ObjectSchema $schema,
        array $providerOptions = [],
        int $timeout = 60,
    ): StructuredResponse {
        $instructions = implode("\n\n", array_map(
            static fn (object $prompt): string => (string) ($prompt->content ?? ''),
            $systemPrompts,
        ));

        $agent = new StructuredAnonymousAgent(
            instructions: $instructions,
            messages: $this->messages->toLaravelAi($messages),
            tools: [],
            schema: fn ($jsonSchema) => $this->schemas->toLaravelAi($schema, $jsonSchema),
        );

        $response = $agent->prompt(
            prompt: '',
            provider: ProviderResolver::toLaravelAi($provider),
            model: $model,
            timeout: $timeout,
        );

        return new StructuredResponse(
            structured: $response->toArray(),
            text: $response->text,
            usage: new \Prism\Prism\ValueObjects\Usage(
                promptTokens: $response->usage->promptTokens,
                completionTokens: $response->usage->completionTokens,
                cacheWriteInputTokens: $response->usage->cacheWriteInputTokens,
                cacheReadInputTokens: $response->usage->cacheReadInputTokens,
                thoughtTokens: $response->usage->reasoningTokens,
            ),
            meta: new ResponseMeta($model),
        );
    }
}
