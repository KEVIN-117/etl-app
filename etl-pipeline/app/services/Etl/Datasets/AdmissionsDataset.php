<?php

namespace App\services\Etl\Datasets;

use App\services\Etl\Resolvers\AdmissionsResolver;
use App\services\Etl\Resolvers\TimeResolver;
use App\services\Etl\Resolvers\TypeResolver;
use Illuminate\Container\Attributes\Log;

class AdmissionsDataset
{
    public function __construct(protected AdmissionsResolver $resolver, protected TimeResolver $timeResolver, protected TypeResolver $typeResolver)
    {

    }
    public function definition(): array
    {
        return [
            'job_name' => 'etl_admissions_dataset',
            'source_table' => 'admisiones',
            'target_table' => 'fact_admisiones',
            'unique_by' => ['id_admision_oltp']
        ];
    }

    public function transform(array $record): array
    {
        return [
            'id_admision_oltp' => $record['id'],
            'time_id' => $this->timeResolver->resolveTimeIdFromDate($record['fecha_admision']),
            'student_id' => $this->resolver->resolveStudentId($record['id_estudiante']),
            'program_id' => $this->resolver->resolveProgramId($record['id_estudiante']),
            'type_id' => $this->typeResolver->resolveTypeId('admision',$record['tipo_admision']),
            'status' => $record['estado'],
            'score' => $record['puntaje'],
        ];
    }
}
