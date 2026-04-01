-- 🎓 facultades
CREATE TABLE facultades (
                            id BIGSERIAL PRIMARY KEY,
                            nombre VARCHAR(150) NOT NULL,
                            codigo VARCHAR(20) UNIQUE,
                            created_at TIMESTAMP,
                            updated_at TIMESTAMP
);

-- 📘 programas
CREATE TABLE programas (
                           id BIGSERIAL PRIMARY KEY,
                           id_facultad BIGINT REFERENCES facultades(id),
                           nombre VARCHAR(150) NOT NULL,
                           nivel VARCHAR(50), -- Licenciatura, Técnico, etc.
                           created_at TIMESTAMP,
                           updated_at TIMESTAMP
);

-- 👨‍🎓 estudiantes
CREATE TABLE estudiantes (
                             id BIGSERIAL PRIMARY KEY,
                             codigo_estudiante VARCHAR(50) UNIQUE NOT NULL,
                             ci VARCHAR(20) UNIQUE,
                             nombres VARCHAR(100),
                             apellidos VARCHAR(100),
                             sexo VARCHAR(10),
                             fecha_nacimiento DATE,
                             email VARCHAR(150),
                             telefono VARCHAR(20),
                             id_programa BIGINT REFERENCES programas(id),
                             estado VARCHAR(50), -- activo, egresado, retirado
                             created_at TIMESTAMP,
                             updated_at TIMESTAMP
);

-- 📝 matriculas
CREATE TABLE matriculas (
                            id BIGSERIAL PRIMARY KEY,
                            id_estudiante BIGINT REFERENCES estudiantes(id),
                            gestion INT NOT NULL,
                            periodo INT, -- 1 o 2
                            fecha_matricula DATE,
                            tipo_matricula VARCHAR(50), -- nuevo, regular, reingreso
                            estado VARCHAR(50),
                            created_at TIMESTAMP,
                            updated_at TIMESTAMP
);

-- 👨‍🏫 docentes
CREATE TABLE docentes (
                          id BIGSERIAL PRIMARY KEY,
                          ci VARCHAR(20) UNIQUE,
                          nombres VARCHAR(100),
                          apellidos VARCHAR(100),
                          sexo VARCHAR(10),
                          tipo_docente VARCHAR(50), -- titular, contratado
                          grado_academico VARCHAR(100),
                          id_facultad BIGINT REFERENCES facultades(id),
                          fecha_ingreso DATE,
                          estado VARCHAR(50),
                          created_at TIMESTAMP,
                          updated_at TIMESTAMP
);

-- 🧑‍💼 administrativos
CREATE TABLE administrativos (
                                 id BIGSERIAL PRIMARY KEY,
                                 ci VARCHAR(20) UNIQUE,
                                 nombres VARCHAR(100),
                                 apellidos VARCHAR(100),
                                 cargo VARCHAR(100),
                                 id_facultad BIGINT REFERENCES facultades(id),
                                 fecha_ingreso DATE,
                                 estado VARCHAR(50),
                                 created_at TIMESTAMP,
                                 updated_at TIMESTAMP
);

-- 📥 admisiones
CREATE TABLE admisiones (
                            id BIGSERIAL PRIMARY KEY,
                            id_estudiante BIGINT REFERENCES estudiantes(id),
                            gestion INT,
                            fecha_admision DATE,
                            tipo_admision VARCHAR(50), -- examen, directa
                            puntaje NUMERIC(5,2),
                            estado VARCHAR(50), -- aprobado, rechazado
                            created_at TIMESTAMP,
                            updated_at TIMESTAMP
);

-- 🎓 becas
CREATE TABLE becas (
                       id BIGSERIAL PRIMARY KEY,
                       id_estudiante BIGINT REFERENCES estudiantes(id),
                       tipo_beca VARCHAR(100),
                       porcentaje NUMERIC(5,2),
                       gestion INT,
                       estado VARCHAR(50),
                       created_at TIMESTAMP,
                       updated_at TIMESTAMP
);

-- 🎓 graduados
CREATE TABLE graduados (
                           id BIGSERIAL PRIMARY KEY,
                           id_estudiante BIGINT REFERENCES estudiantes(id),
                           fecha_graduacion DATE,
                           modalidad VARCHAR(50), -- tesis, examen de grado, etc.
                           promedio_final NUMERIC(5,2),
                           created_at TIMESTAMP,
                           updated_at TIMESTAMP
);

-- Para ETL y performance, agrega índices:
CREATE INDEX idx_matriculas_gestion ON matriculas(gestion);
CREATE INDEX idx_estudiantes_programa ON estudiantes(id_programa);
CREATE INDEX idx_docentes_facultad ON docentes(id_facultad);


CREATE INDEX idx_matriculas_estudiante ON matriculas(id_estudiante);

-- 🧩 Paso 0: Datos base (catálogos)

-- Facultades
INSERT INTO facultades (nombre, codigo, created_at, updated_at) VALUES
                                                                    ('Facultad de Ingeniería', 'ING', NOW(), NOW()),
                                                                    ('Facultad de Ciencias Económicas', 'ECO', NOW(), NOW()),
                                                                    ('Facultad de Ciencias de la Salud', 'SAL', NOW(), NOW()),
                                                                    ('Facultad de Derecho', 'DER', NOW(), NOW()),
                                                                    ('Facultad de Humanidades', 'HUM', NOW(), NOW());

-- Programas por facultad
INSERT INTO programas (id_facultad, nombre, nivel, created_at, updated_at)
SELECT f.id, p.nombre, p.nivel, NOW(), NOW()
FROM facultades f
         JOIN (
    VALUES
        -- Ingeniería
        ('ING','Ingeniería Civil','Licenciatura'),
        ('ING','Ingeniería de Sistemas','Licenciatura'),
        ('ING','Ingeniería Industrial','Licenciatura'),
        ('ING','Ingeniería Eléctrica','Licenciatura'),
        ('ING','Ingeniería Mecánica','Licenciatura'),

        -- Económicas
        ('ECO','Administración de Empresas','Licenciatura'),
        ('ECO','Contaduría Pública','Licenciatura'),
        ('ECO','Economía','Licenciatura'),
        ('ECO','Finanzas','Licenciatura'),

        -- Salud
        ('SAL','Medicina','Licenciatura'),
        ('SAL','Odontología','Licenciatura'),
        ('SAL','Enfermería','Licenciatura'),
        ('SAL','Bioquímica y Farmacia','Licenciatura'),

        -- Derecho
        ('DER','Derecho','Licenciatura'),
        ('DER','Ciencias Políticas','Licenciatura'),

        -- Humanidades
        ('HUM','Psicología','Licenciatura'),
        ('HUM','Historia','Licenciatura'),
        ('HUM','Filosofía','Licenciatura'),
        ('HUM','Literatura','Licenciatura')
) AS p(codigo_facultad,nombre,nivel)
              ON f.codigo = p.codigo_facultad;


SELECT * FROM programas p
                  JOIN facultades f ON p.id_facultad = f.id
LIMIT 10;
SELECT count(*) FROM programas;
SELECT * FROM programas LIMIT 10;

-- ‍🎓 ESTUDIANTES (50k registros)
INSERT INTO estudiantes (
    codigo_estudiante,
    ci,
    nombres,
    apellidos,
    sexo,
    fecha_nacimiento,
    email,
    telefono,
    id_programa,
    estado,
    created_at,
    updated_at
)
SELECT
    'EST' || gs,
    (1000000 + gs)::TEXT,
    (ARRAY['Juan','Luis','Carlos','Ana','Maria','Jose','Lucia'])[floor(random()*7)+1],
    (ARRAY['Perez','Gomez','Flores','Rojas','Vargas','Torrez'])[floor(random()*6)+1],
    (ARRAY['M','F'])[floor(random()*2)+1],
    DATE '1995-01-01' + (random() * 5000)::INT,
    'user' || gs || '@mail.com',
    '7' || (random()*10000000)::INT,
    (SELECT id FROM programas ORDER BY random() LIMIT 1) AS id_programa,
    (ARRAY['activo','egresado','retirado'])[floor(random()*3)+1],
    NOW(),
    NOW()
FROM generate_series(1, 50000) AS gs;

SELECT * FROM estudiantes LIMIT 10;
SELECT count(*) FROM estudiantes;

SELECT e.id, e.codigo_estudiante, e.nombres, e.apellidos, p.nombre  AS programa, p.id AS id_programa
FROM estudiantes e
         JOIN programas p ON e.id_programa = p.id
LIMIT 10;

-- 📝 MATRÍCULAS (80k registros)
INSERT INTO matriculas (
    id_estudiante,
    gestion,
    periodo,
    fecha_matricula,
    tipo_matricula,
    estado,
    created_at,
    updated_at
)
SELECT
    (SELECT id FROM estudiantes ORDER BY random() LIMIT 1),
    2018 + (random()*7)::INT,
    (random()*2 + 1)::INT,
    NOW() - (random()*1000 || ' days')::INTERVAL,
    (ARRAY['nuevo','regular','reingreso'])[floor(random()*3)+1],
    'activo',
    NOW(),
    NOW()
FROM generate_series(1, 80000);

SELECT * FROM matriculas LIMIT 10;
SELECT count(*) FROM matriculas;
select * from estudiantes;

SELECT DISTINCT 'matricula' as category,
                tipo_matricula as name,
                NOW() as created_at,
                NOW() as updated_at
FROM matriculas;

SELECT DISTINCT 'admision', tipo_admision, NOW(), NOW()
FROM admisiones;

SELECT DISTINCT 'beca', tipo_beca, NOW(), NOW()
FROM becas;


-- 👨‍🏫 DOCENTES (2k registros)
INSERT INTO docentes (
    ci,
    nombres,
    apellidos,
    sexo,
    tipo_docente,
    grado_academico,
    id_facultad,
    fecha_ingreso,
    estado,
    created_at,
    updated_at
)
SELECT
    (2000000 + gs)::TEXT,
    (ARRAY['Luis','Marco','Elena','Sofia','Pedro'])[floor(random()*5)+1],
    (ARRAY['Lopez','Mamani','Quispe','Rojas'])[floor(random()*4)+1],
    (ARRAY['M','F'])[floor(random()*2)+1],
    (ARRAY['titular','contratado'])[floor(random()*2)+1],
    (ARRAY['Licenciatura','Maestria','Doctorado'])[floor(random()*3)+1],
    (SELECT id FROM facultades ORDER BY random() LIMIT 1),
    NOW() - (random()*3000 || ' days')::INTERVAL,
    'activo',
    NOW(),
    NOW()
FROM generate_series(1, 2000) gs;

SELECT * FROM docentes LIMIT 10;
SELECT count(*) FROM docentes;

-- 🧑‍💼 ADMINISTRATIVOS (1k)
INSERT INTO administrativos (
    ci,
    nombres,
    apellidos,
    cargo,
    id_facultad,
    fecha_ingreso,
    estado,
    created_at,
    updated_at
)
SELECT
    (3000000 + gs)::TEXT,
    'Admin' || gs,
    'Apellido' || gs,
    (ARRAY['Secretario','Contador','Auxiliar'])[floor(random()*3)+1],
    (SELECT id FROM facultades ORDER BY random() LIMIT 1),
    NOW() - (random()*2000 || ' days')::INTERVAL,
    'activo',
    NOW(),
    NOW()
FROM generate_series(1, 1000) gs;

SELECT * FROM administrativos LIMIT 10;
SELECT count(*) FROM administrativos;


-- 📥 ADMISIONES (20k)
INSERT INTO admisiones (
    id_estudiante,
    gestion,
    fecha_admision,
    tipo_admision,
    puntaje,
    estado,
    created_at,
    updated_at
)
SELECT
    (SELECT id FROM estudiantes ORDER BY random() LIMIT 1) AS estudiante_id,
    anio AS gestion,
    make_date(anio, (1 + floor(random()*12))::INT, (1 + floor(random()*28))::INT) AS fecha_admision,
    (ARRAY['examen','directa'])[floor(random()*2)+1] AS tipo_ingreso,
    (random()*100)::NUMERIC(5,2) AS nota,
    (ARRAY['aprobado','rechazado'])[floor(random()*2)+1] AS estado,
    NOW() AS created_at,
    NOW() AS updated_at
FROM (
         SELECT 1999 + (random()*7)::INT AS anio
         FROM generate_series(1, 20000)
     ) t;
/*SELECT
    (SELECT id FROM estudiantes ORDER BY random() LIMIT 1),
    1999 + (random()*7)::INT,
    NOW() - (random()*3000 || ' days')::INTERVAL,
    (ARRAY['examen','directa'])[floor(random()*2)+1],
    (random()*100)::NUMERIC(5,2),
    (ARRAY['aprobado','rechazado'])[floor(random()*2)+1],
    NOW(),
    NOW()
FROM generate_series(1, 20000);*/

SELECT DISTINCT 'matricula' as category,
                tipo_matricula as name,
                NOW() as created_at,
                NOW() as updated_at
FROM matriculas;

SELECT * FROM admisiones LIMIT 10;
SELECT count(*) FROM admisiones;


-- 🎓 BECAS (10k)
INSERT INTO becas (
    id_estudiante,
    tipo_beca,
    porcentaje,
    gestion,
    estado,
    created_at,
    updated_at
)
SELECT
    (SELECT id FROM estudiantes ORDER BY random() LIMIT 1),
    (ARRAY['excelencia','economica','deportiva'])[floor(random()*3)+1],
    (random()*100)::NUMERIC(5,2),
    2018 + (random()*7)::INT,
    'activa',
    NOW(),
    NOW()
FROM generate_series(1, 10000);

SELECT * FROM becas LIMIT 10;
SELECT count(*) FROM becas;


-- 🎓 GRADUADOS (8k)
INSERT INTO graduados (
    id_estudiante,
    fecha_graduacion,
    modalidad,
    promedio_final,
    created_at,
    updated_at
)
SELECT
    (SELECT id FROM estudiantes ORDER BY random() LIMIT 1),
    NOW() - (random()*2000 || ' days')::INTERVAL,
    (ARRAY['tesis','internado','proyecto'])[floor(random()*3)+1],
    (60 + random()*40)::NUMERIC(5,2),
    NOW(),
    NOW()
FROM generate_series(1, 8000);

update graduados g set modalidad = 'internado'
where g.modalidad = 'examen';

SELECT * FROM graduados LIMIT 10;
SELECT count(*) FROM graduados;

---
SELECT DISTINCT 'matricula' as category,
                tipo_matricula as name,
                NOW() as created_at,
                NOW() as updated_at
FROM matriculas;
SELECT DISTINCT 'beca' as category,
                tipo_beca as name,
                NOW() as created_at,
                NOW() as updated_at
FROM becas;
SELECT DISTINCT 'admision' as category,
                tipo_admision as name,
                NOW() as created_at,
                NOW() as updated_at
FROM admisiones;
SELECT DISTINCT 'docente' as category,
                tipo_docente as name,
                NOW() as created_at,
                NOW() as updated_at
FROM docentes;
SELECT DISTINCT 'graduado' as category,
                modalidad as name,
                NOW() as created_at,
                NOW() as updated_at
FROM graduados;

-- 🚀 Resultado final

/* Tenemos aproximadamente:
* 👨‍🎓 50,000 estudiantes
* 📝 80,000 matrículas
* 👨‍🏫 2,000 docentes
* 🧑‍💼 1,000 administrativos
* 📥 20,000 admisiones
* 🎓 10,000 becas
* 🎓 8,000 graduados
*/

-- simular cambios para ETL incremental:
UPDATE estudiantes
SET updated_at = NOW()
WHERE id % 100 = 0;

INSERT INTO dim_tiempos (
    date,
    year,
    month,
    day,
    week,
    quarter,
    day_of_week,
    month_name,
    created_at,
    updated_at
)
SELECT
    d::date as date,
    EXTRACT(YEAR FROM d) as year,
    EXTRACT(MONTH FROM d) as month,
    EXTRACT(DAY FROM d) as day,
    EXTRACT(WEEK FROM d) as week,
    EXTRACT(QUARTER FROM d) as quarter,
    TO_CHAR(d, 'Day') AS day_of_week,
    TO_CHAR(d, 'Month') AS month_name,
    NOW() as created_at,
    NOW() as updated_at
FROM generate_series(
         '1800-01-01'::date,
         '2035-12-31'::date,
         '1 day'
     ) AS d;


select * from estudiantes LIMIT 10;
SELECT * FROM programas LIMIT 10;
