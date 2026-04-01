<?php

namespace App\services\Etl\EtlRunnerService;

use App\services\Etl\Datasets\AdmissionsDataset;
use App\services\Etl\Datasets\Dims\TimeDataset;
use App\services\Etl\Datasets\Dims\TypeDataset;
use App\services\Etl\Datasets\EnrollmentDataset;
use App\services\Etl\Datasets\FacultyDataset;
use App\services\Etl\Datasets\GraduateDataset;
use App\services\Etl\Datasets\ProgramDataset;
use App\services\Etl\Datasets\ScholarshipDataset;
use App\services\Etl\Datasets\StudentDataset;
use App\services\Etl\Datasets\TeacherDataset;
use App\services\Etl\Resolvers\AdmissionsResolver;
use App\services\Etl\Resolvers\EnrollmentResolver;
use App\services\Etl\Resolvers\FacultyResolver;
use App\services\Etl\Resolvers\GraduateResolver;
use App\services\Etl\Resolvers\ProgramResolver;
use App\services\Etl\Resolvers\StudentResolver;
use App\services\Etl\Resolvers\TimeResolver;
use App\services\Etl\Resolvers\TypeResolver;

class DatasetRegistry
{
    protected array $datasets = [];
    protected array $dims = [];
    public function __construct()
    {
        $this->dims['dim_time'] = new TimeDataset();
        $this->dims['dim_types'] = new TypeDataset();

        $this->datasets['faculties'] = new FacultyDataset();
        $this->datasets['programs'] = new ProgramDataset(new ProgramResolver());
        $this->datasets['students'] = new StudentDataset(new StudentResolver(), new TimeResolver());
        $this->datasets['admissions'] = new AdmissionsDataset(new AdmissionsResolver(), new TimeResolver(), new TypeResolver());
        $this->datasets['enrollment'] = new EnrollmentDataset(new EnrollmentResolver(), new TimeResolver(), new TypeResolver());
        $this->datasets['graduate'] = new GraduateDataset(new GraduateResolver(), new TimeResolver(), new TypeResolver());
        $this->datasets['teachers'] = new TeacherDataset(new TimeResolver(), new TypeResolver(), new FacultyResolver());
        $this->datasets['scholarships'] = new ScholarshipDataset(new GraduateResolver(), new TypeResolver(), new TimeResolver());
    }

    public function for(string $name): array
    {
        return $this->datasets[$name]->definition();
    }

    public function transform(string $name, object $row): array
    {
        return $this->datasets[$name]->transform($row);
    }

    public function dims(): array
    {
        return $this->dims;
    }

    public function datasets(): array
    {
        return $this->datasets;
    }

    public function names(): array
    {
        return array_keys($this->datasets);
    }
}
