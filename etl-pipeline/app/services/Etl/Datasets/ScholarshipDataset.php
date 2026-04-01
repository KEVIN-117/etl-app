<?php

namespace App\services\Etl\Datasets;

use App\services\Etl\Resolvers\GraduateResolver;
use App\services\Etl\Resolvers\TimeResolver;
use App\services\Etl\Resolvers\TypeResolver;

class ScholarshipDataset
{
    public function __construct(protected GraduateResolver $resolver, protected TypeResolver $typeResolver, protected TimeResolver $timeResolver)
    {
    }
    public function definition(): array
    {
        return [
            'job_name' => 'etl_scholarship_dataset',
            'source_table' => 'becas',
            'target_table' => 'fact_becas',
            'unique_by' => ['time_id', 'student_id', 'program_id', 'type_id', 'percentage']
        ];
    }

    public function transform(array $record): array
    {
        return [
            'time_id' => $this->timeResolver->resolveTimeIdFromGestion($record['gestion']),
            'student_id' => $this->resolver->resolveStudentId($record['id_estudiante']),
            'program_id' => $this->resolver->resolveProgramId($record['id_estudiante']),
            'type_id' => $this->typeResolver->resolveTypeId('beca', $record['tipo_beca']),
            'percentage' => $record['porcentaje'],
            'amount' => 1,
        ];
    }
}
