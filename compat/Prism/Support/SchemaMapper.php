<?php

namespace Prism\Prism\Support;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Prism\Prism\Schema\ArraySchema;
use Prism\Prism\Schema\ObjectSchema;
use Prism\Prism\Schema\Schema;
use Prism\Prism\Schema\StringSchema;

final class SchemaMapper
{
    /**
     * @return array<string, mixed>
     */
    public function toLaravelAi(ObjectSchema $schema, JsonSchema $jsonSchema): array
    {
        $mapped = [];

        foreach ($schema->properties as $property) {
            $type = $this->mapType($property, $jsonSchema);
            $type->description($property->description);

            if (in_array($property->name, $schema->requiredFields, true)) {
                $type->required();
            }

            $mapped[$property->name] = $type;
        }

        return $mapped;
    }

    private function mapType(Schema $schema, JsonSchema $jsonSchema): mixed
    {
        return match (true) {
            $schema instanceof ArraySchema => $jsonSchema->array()->items(
                $this->mapType($schema->items, $jsonSchema)
            ),
            $schema instanceof ObjectSchema => $jsonSchema->object(
                $this->toLaravelAi($schema, $jsonSchema)
            ),
            $schema instanceof StringSchema => $jsonSchema->string(),
            default => $jsonSchema->string(),
        };
    }
}
