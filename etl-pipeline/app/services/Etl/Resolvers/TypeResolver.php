<?php

namespace App\services\Etl\Resolvers;

use Illuminate\Support\Facades\DB;

class TypeResolver
{
    public function resolveTypeId(string $category, string $typeName): int
    {
        return DB::table('dim_tipos')
            ->where('category', $category)
            ->where('name', $typeName)
            ->value('id');
    }
}
