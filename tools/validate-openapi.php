<?php

declare(strict_types=1);

use Symfony\Component\Yaml\Yaml;

require __DIR__.'/../backend/vendor/autoload.php';

$path = $argv[1] ?? __DIR__.'/../docs/openapi.yaml';

if (! is_file($path)) {
    fwrite(STDERR, "OpenAPI file not found: {$path}\n");
    exit(1);
}

try {
    $document = Yaml::parseFile($path);
} catch (Throwable $exception) {
    fwrite(STDERR, "YAML parse failed: {$exception->getMessage()}\n");
    exit(1);
}

if (! is_array($document) || ($document['openapi'] ?? null) !== '3.1.1') {
    fwrite(STDERR, "Expected an OpenAPI 3.1.1 document.\n");
    exit(1);
}

$errors = [];
$referenceCount = 0;

$resolvePointer = static function (array $root, string $reference): bool {
    if (! str_starts_with($reference, '#/')) {
        return false;
    }

    $current = $root;
    foreach (explode('/', substr($reference, 2)) as $segment) {
        $segment = str_replace(['~1', '~0'], ['/', '~'], $segment);
        if (! is_array($current) || ! array_key_exists($segment, $current)) {
            return false;
        }
        $current = $current[$segment];
    }

    return true;
};

$walk = function (mixed $value, string $location = '#') use (&$walk, &$errors, &$referenceCount, $document, $resolvePointer): void {
    if (! is_array($value)) {
        return;
    }

    foreach ($value as $key => $child) {
        $childLocation = $location.'/'.str_replace(['~', '/'], ['~0', '~1'], (string) $key);
        if ($key === '$ref' && is_string($child)) {
            $referenceCount++;
            if (! $resolvePointer($document, $child)) {
                $errors[] = "Unresolved reference {$child} at {$childLocation}";
            }
        }
        $walk($child, $childLocation);
    }
};

$walk($document);

if ($errors !== []) {
    foreach ($errors as $error) {
        fwrite(STDERR, $error."\n");
    }
    exit(1);
}

$pathCount = is_array($document['paths'] ?? null) ? count($document['paths']) : 0;
$schemaCount = is_array($document['components']['schemas'] ?? null)
    ? count($document['components']['schemas'])
    : 0;

fwrite(STDOUT, "OpenAPI 3.1.1 YAML parsed successfully.\n");
fwrite(STDOUT, "Paths: {$pathCount}\n");
fwrite(STDOUT, "Schemas: {$schemaCount}\n");
fwrite(STDOUT, "Resolved local references: {$referenceCount}\n");
