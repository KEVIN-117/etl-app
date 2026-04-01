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
        DB::table('dim_tipos')->insert($rows);


        $typeScholarship = $db::getInstance()->source()->select("
            SELECT DISTINCT 'beca' as category,
                            tipo_beca as name,
                            NOW() as created_at,
                            NOW() as updated_at
            FROM becas
        ");

        $rows = array_map(fn($record) => $this->transform((array) $record), $typeScholarship);
        DB::table('dim_tipos')->insert($rows);


        $typeAdmission = $db::getInstance()->source()->select("
            SELECT DISTINCT 'admision' as category,
                            tipo_admision as name,
                            NOW() as created_at,
                            NOW() as updated_at
            FROM admisiones
        ");
        $rows = array_map(fn($record) => $this->transform((array) $record), $typeAdmission);
        DB::table('dim_tipos')->insert($rows);

        $typeTeacher = $db::getInstance()->source()->select("
            SELECT DISTINCT 'docente' as category,
                tipo_docente as name,
                NOW() as created_at,
                NOW() as updated_at
            FROM docentes
        ");
        $rows = array_map(fn($record) => $this->transform((array) $record), $typeTeacher);
        DB::table('dim_tipos')->insert($rows);

        $typeGraduate = $db::getInstance()->source()->select("
            SELECT DISTINCT 'graduado' as category,
                            modalidad as name,
                            NOW() as created_at,
                            NOW() as updated_at
            FROM graduados
        ");
        $rows = array_map(fn($record) => $this->transform((array) $record), $typeGraduate);
        DB::table('dim_tipos')->insert($rows);
    }
}
