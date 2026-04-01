<?php

namespace App\services\Etl\Datasets;

use App\services\Etl\Resolvers\ProgramResolver;

class ProgramDataset
{
    public function __construct(protected ProgramResolver $resolver){}
    public function definition(): array
    {
        return [
            'job_name' => 'etl_program_dataset',
            'source_table' => 'programas',
            'target_table' => 'dim_programas',
            'unique_by' => ['id_programa_oltp']
        ];
    }

    public function transform(array $record): array
    {
        return [
            'id_programa_oltp' => $record['id'],
            'name' => $record['nombre'],
            'code' => $this->getCode($record['nombre']),
            'faculty_id' => $this->resolver->resolveProgramId($record['id_facultad']),
            'level' => $record['nivel'],
        ];
    }

    private function getCode(string $code): string
    {
        return strtoupper(str_replace(' ', '_', $code));
    }
}
