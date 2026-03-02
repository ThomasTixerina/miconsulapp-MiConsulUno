CREATE TEMPORARY TABLE temp_min_esp AS
SELECT
    MIN(id) as min_id,
    especialidad,
    practica_id
FROM especialidades
GROUP BY
    especialidad,
    practica_id;

UPDATE ospos_items o
JOIN especialidades e ON o.especialidad = e.id
JOIN temp_min_esp t ON e.especialidad = t.especialidad
AND e.practica_id = t.practica_id
SET
    o.especialidad = t.min_id;

DELETE e
FROM
    especialidades e
    LEFT JOIN temp_min_esp t ON e.id = t.min_id
WHERE
    t.min_id IS NULL;

SELECT "Deduplication complete." AS Result;