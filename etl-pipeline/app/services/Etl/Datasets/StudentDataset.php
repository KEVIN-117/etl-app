<?php

namespace App\services\Etl\Datasets;

use App\services\Etl\Resolvers\StudentResolver;
use App\services\Etl\Resolvers\TimeResolver;

class StudentDataset
{
    public function __construct(protected StudentResolver $resolver, protected TimeResolver $timeResolver)
    {

    }
    public function definition(): array
    {
        return [
            'job_name' => 'etl_student_dataset',
            'source_table' => 'estudiantes',
            'target_table' => 'dim_estudiantes',
            'unique_by' => ['id_estudiante_oltp']
        ];
    }

    public function transform(array $record): array
    {
        return [
            'id_estudiante_oltp' => $record['id'],
            'ci' => $record['ci'],
            'time_id' => $this->timeResolver->resolveTimeIdFromDate($record['fecha_nacimiento']),
            'birth_date' => $record['fecha_nacimiento'],
            'estado' => $record['estado'],
            'gender' => $record['sexo'],
            'program_id' => $this->resolver->resolveProgramId($record['id_programa']),
        ];
    }
}
