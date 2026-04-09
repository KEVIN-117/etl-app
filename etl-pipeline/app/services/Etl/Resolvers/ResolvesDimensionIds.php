<?php

namespace App\services\Etl\Resolvers;

use Illuminate\Support\Facades\Schema;
use RuntimeException;

trait ResolvesDimensionIds
{
    protected function requireResolvedId(mixed $value, string $entity, array $context = []): int
    {
        if ($value !== null) {
            return (int) $value;
        }

        $details = [];
        foreach ($context as $key => $contextValue) {
            $details[] = "{$key}={$contextValue}";
        }

        $message = "Unable to resolve {$entity}";
        if ($details !== []) {
            $message .= ' (' . implode(', ', $details) . ')';
        }

        throw new RuntimeException($message);
    }

    protected function facultyOltpColumn(): string
    {
        if (Schema::hasColumn('dim_facultads', 'id_facultad_oltp')) {
            return 'id_facultad_oltp';
        }

        return 'id_facultad_oltp ';
    }
}
