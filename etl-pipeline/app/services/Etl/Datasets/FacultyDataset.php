<?php

namespace App\services\Etl\Datasets;

class FacultyDataset
{
    public function definition(): array
    {
        return [
            'job_name' => 'etl_faculty_dataset',
            'source_table' => 'facultades',
            'target_table' => 'dim_facultads',
            'unique_by' => ['id_facultad_oltp ']
        ];
    }
    public function transform(array $record): array
    {
        return [
            'id_facultad_oltp ' => $record['id'],
            'name' => $record['nombre'],
            'code' => $record['codigo'],
            'status' => $record['estado'] ?? 'active',
        ];
    }
}
