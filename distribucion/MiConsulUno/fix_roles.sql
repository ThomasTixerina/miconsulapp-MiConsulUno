INSERT INTO
    cat_tipo_usuarios (
        practica_id,
        cat,
        tipo_usuario,
        accesos
    )
SELECT id, 1, 'Administrador de sistema', 1
FROM practica;

INSERT INTO
    cat_tipo_usuarios (
        practica_id,
        cat,
        tipo_usuario,
        accesos
    )
SELECT id, 2, 'Encargado', 1
FROM practica;

INSERT INTO
    cat_tipo_usuarios (
        practica_id,
        cat,
        tipo_usuario,
        accesos
    )
SELECT id, 3, 'Recepcionista', 1
FROM practica;

INSERT INTO
    cat_tipo_usuarios (
        practica_id,
        cat,
        tipo_usuario,
        accesos
    )
SELECT id, 4, 'Doctor', 1
FROM practica;

SELECT "Roles inserted successfully" as Result;