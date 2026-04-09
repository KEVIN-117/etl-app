<?php

namespace App\services\Etl\Datasets\Dims;

use App\services\Etl\OltpDatabaseConnection;
use Illuminate\Support\Facades\DB;

class TypeDataset
{

    private function transform(array $record): array
    {
        return [
            'category' => $record['category'],
            'name' => $record['name'],
            'created_at' => $record['created_at'],
            'updated_at' => $record['updated_at']
        ];
    }

    public function run(): void
    {
        $db = OltpDatabaseConnection::getInstance();
        $typeEnrollment = $db::getInstance()->source()->select("
            SELECT DISTINCT 'matricula' as category,
                            tipo_matricula as name,
                            NOW() as created_at,
                            NOW() as updated_at
            FROM matriculas
        ");

        $rows = array_map(fn($record) => $this->transform((array) $record), $typeEnrollment);
        $this->storeRows($rows);


        $typeScholarship = $db::getInstance()->source()->select("
            SELECT DISTINCT 'beca' as category,
                            tipo_beca as name,
                            NOW() as created_at,
                            NOW() as updated_at
            FROM becas
        ");

        $rows = array_map(fn($record) => $this->transform((array) $record), $typeScholarship);
        $this->storeRows($rows);


        $typeAdmission = $db::getInstance()->source()->select("
            SELECT DISTINCT 'admision' as category,
                            tipo_admision as name,
                            NOW() as created_at,
                            NOW() as updated_at
            FROM admisiones
        ");
        $rows = array_map(fn($record) => $this->transform((array) $record), $typeAdmission);
        $this->storeRows($rows);

        $typeTeacher = $db::getInstance()->source()->select("
            SELECT DISTINCT 'docente' as category,
                tipo_docente as name,
                NOW() as created_at,
                NOW() as updated_at
            FROM docentes
        ");
        $rows = array_map(fn($record) => $this->transform((array) $record), $typeTeacher);
        $this->storeRows($rows);

        $typeGraduate = $db::getInstance()->source()->select("
            SELECT DISTINCT 'graduado' as category,
                            modalidad as name,
                            NOW() as created_at,
                            NOW() as updated_at
            FROM graduados
        ");
        $rows = array_map(fn($record) => $this->transform((array) $record), $typeGraduate);
        $this->storeRows($rows);
    }

    private function storeRows(array $rows): void
    {
        foreach ($rows as $row) {
            DB::table('dim_tipos')->updateOrInsert(
                [
                    'category' => $row['category'],
                    'name' => $row['name'],
                ],
                [
                    'created_at' => $row['created_at'],
                    'updated_at' => $row['updated_at'],
                ]
            );
        }
    }
}
