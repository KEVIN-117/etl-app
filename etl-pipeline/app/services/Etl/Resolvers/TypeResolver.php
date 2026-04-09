<?php

namespace App\services\Etl\Resolvers;

use Illuminate\Support\Facades\DB;

class TypeResolver
{
    use ResolvesDimensionIds;

    public function resolveTypeId(string $category, string $typeName): int
    {
        return $this->requireResolvedId(
            DB::table('dim_tipos')
                ->where('category', $category)
                ->where('name', $typeName)
                ->value('id'),
            'type_id',
            ['category' => $category, 'name' => $typeName]
        );
    }
}
