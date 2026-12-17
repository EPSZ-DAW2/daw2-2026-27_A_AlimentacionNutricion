USE `daw2_alimentacion`;

-- Ampliación de comentarios: destino (publicación o receta), autor real y rol visible.
-- Los comentarios siguen pasando por el panel de moderación existente.

ALTER TABLE `Comentario1`
  ADD COLUMN `Publicacion_ID` INT UNSIGNED NULL AFTER `Moderador_ID`,
  ADD COLUMN `Receta_ID` INT UNSIGNED NULL AFTER `Publicacion_ID`,
  ADD COLUMN `Autor_Usuario_ID` INT UNSIGNED NULL AFTER `Receta_ID`,
  ADD CONSTRAINT `fk_comentario1_publicacion` FOREIGN KEY (`Publicacion_ID`)
    REFERENCES `Publicacion1` (`Publicacion_ID`) ON DELETE CASCADE ON UPDATE RESTRICT,
  ADD CONSTRAINT `fk_comentario1_receta` FOREIGN KEY (`Receta_ID`)
    REFERENCES `Receta1` (`Receta_ID`) ON DELETE CASCADE ON UPDATE RESTRICT,
  ADD CONSTRAINT `fk_comentario1_autor` FOREIGN KEY (`Autor_Usuario_ID`)
    REFERENCES `Usuario` (`Usuario_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT;

-- Los comentarios ya existentes fueron escritos por sus registrados.
UPDATE `Comentario1` SET `Autor_Usuario_ID` = `Registrado_ID` WHERE `Autor_Usuario_ID` IS NULL;

ALTER TABLE `Comentario1` MODIFY COLUMN `Autor_Usuario_ID` INT UNSIGNED NOT NULL;

-- Vista para que el panel de moderación vea autor, rol y destino del comentario.
CREATE OR REPLACE VIEW `v_comentarios_moderacion` AS
SELECT
    c.`Comentario_ID`,
    c.`Registrado_ID`,
    c.`Moderador_ID`,
    c.`Publicacion_ID`,
    c.`Receta_ID`,
    c.`Autor_Usuario_ID`,
    u.`Username` AS `Autor`,
    CASE
        WHEN EXISTS (SELECT 1 FROM `Super_Administrador` sa WHERE sa.Usuario_ID = c.Autor_Usuario_ID) THEN 'Administrador'
        WHEN EXISTS (SELECT 1 FROM `Moderador` m WHERE m.Usuario_ID = c.Autor_Usuario_ID) THEN 'Moderador'
        WHEN EXISTS (SELECT 1 FROM `Nutricionista` n WHERE n.Usuario_ID = c.Autor_Usuario_ID) THEN 'Nutricionista'
        WHEN EXISTS (SELECT 1 FROM `Registrado` r WHERE r.Usuario_ID = c.Autor_Usuario_ID) THEN 'Registrado'
        ELSE 'Usuario'
    END AS `RolAutor`,
    p2.`Titulo` AS `Publicacion_Titulo`,
    r2.`Titulo` AS `Receta_Titulo`,
    d.`Titulo`,
    d.`Contenido`,
    d.`Fecha`,
    d.`Estado`
FROM `Comentario1` c
INNER JOIN `Comentario2` d ON d.Comentario_ID = c.Comentario_ID
INNER JOIN `Usuario` u ON u.Usuario_ID = c.Autor_Usuario_ID
LEFT JOIN `Publicacion1` p1 ON p1.Publicacion_ID = c.Publicacion_ID
LEFT JOIN `Publicacion2` p2 ON p2.Publicacion_ID = p1.Publicacion_ID
LEFT JOIN `Receta1` r1 ON r1.Receta_ID = c.Receta_ID
LEFT JOIN `Receta2` r2 ON r2.Receta_ID = r1.Receta_ID;
