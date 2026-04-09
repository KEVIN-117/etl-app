<?php

namespace App\services\Etl\Datasets;

use App\services\Etl\Resolvers\GraduateResolver;
use App\services\Etl\Resolvers\TimeResolver;
use App\services\Etl\Resolvers\TypeResolver;

class GraduateDataset
{
    public function __construct(protected GraduateResolver $resolver, protected TimeResolver $timeResolver, protected TypeResolver $typeResolver)
    {
    }
    public function definition(): array
    {
        return [
            'job_name' => 'etl_graduate_dataset',
            'source_table' => 'graduados',
            'target_table' => 'fact_graduados',
            'unique_by' => ['time_id', 'student_id', 'program_id', 'modality', 'final_average']
        ];
    }

    public function transform(array $record): array
    {
        return [
            'time_id' => $this->timeResolver->resolveTimeIdFromDate($record['fecha_graduacion']),
            'student_id' => $this->resolver->resolveStudentId($record['id_estudiante']),
            'program_id' => $this->resolver->resolveProgramId($record['id_estudiante']),
            'modality' => $record['modalidad'],
            'final_average' => $record['promedio_final'],
            'amount' => 1,
        ];
    }
}
