<?php

namespace App\services\Etl\Datasets;

use App\services\Etl\Resolvers\EnrollmentResolver;
use App\services\Etl\Resolvers\TimeResolver;
use App\services\Etl\Resolvers\TypeResolver;

class EnrollmentDataset
{
    public function __construct(protected EnrollmentResolver $resolver, protected TimeResolver $timeResolver, protected TypeResolver $typeResolver)
    {

    }
    public function definition(): array
    {
        return [
            'job_name' => 'etl_enrollment_dataset',
            'source_table' => 'matriculas',
            'target_table' => 'fact_matriculas',
            'unique_by' => ['id_matricula_oltp']
        ];
    }

    public function transform(array $record): array
    {
        return [
            'id_matricula_oltp' => $record['id'],
            'time_id' => $this->timeResolver->resolveTimeIdFromDate($record['fecha_matricula']),
            'student_id' => $this->resolver->resolveStudentId($record['id_estudiante']),
            'program_id' => $this->resolver->resolveProgramId($record['id_estudiante']),
            'faculty_id' => $this->resolver->resolveFacultyId($record['id_estudiante']),
            'type_id' => $this->typeResolver->resolveTypeId('matricula', $record['tipo_matricula']),
            'period' => $record['periodo'],
            'amount' => 1,
        ];
    }
}
