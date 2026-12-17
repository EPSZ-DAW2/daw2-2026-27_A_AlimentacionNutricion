USE `daw2_alimentacion`;

-- Comentarios de prueba asociados a la publicación 1 y a la receta 1.
INSERT INTO `Comentario1` (`Registrado_ID`, `Moderador_ID`, `Publicacion_ID`, `Receta_ID`, `Autor_Usuario_ID`)
VALUES
    (1, 2, 1, NULL, 1),
    (1, 2, NULL, 1, 1);

SET @primer_comentario = LAST_INSERT_ID();
SET @segundo_comentario = @primer_comentario + 1;

INSERT INTO `Comentario2` (`Comentario_ID`, `Fecha`, `Contenido`, `Titulo`, `Estado`)
VALUES
    (@primer_comentario, '2026-03-03 17:00:00', '¿Qué recipiente recomendáis para llevar la ensalada?', 'Comentario', 'aprobado'),
    (@segundo_comentario, '2026-03-03 18:00:00', 'La ensalada de tomate y pepino me ha quedado muy bien.', 'Comentario', 'aprobado');
