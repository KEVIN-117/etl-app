<?php

namespace App\services\Etl\Datasets;

use App\services\Etl\Resolvers\EnrollmentResolver;
use App\services\Etl\Resolvers\FacultyResolver;
use App\services\Etl\Resolvers\TimeResolver;
use App\services\Etl\Resolvers\TypeResolver;

class TeacherDataset
{
    public function __construct(protected TimeResolver $timeResolver, protected TypeResolver $typeResolver, protected FacultyResolver
    $facultyResolver) {}
    public function definition(): array
    {
        return [
            'job_name' => 'etl_teacher_dataset',
            'source_table' => 'docentes',
            'target_table' => 'fact_docentes',
            'unique_by' => ['']
        ];
    }

    public function transform(array $record): array
    {
        return [
            'time_id' => $this->timeResolver->resolveTimeIdFromDate($record['fecha_ingreso']),
            'faculty_id' => $this->facultyResolver->resolveFacultyId($record['id_facultad']),
            'type_id' => $this->typeResolver->resolveTypeId('docente', $record['tipo_docente']),
            'degree' => $record['grado_academico'],
            'amount' => 1,
        ];
    }
}
