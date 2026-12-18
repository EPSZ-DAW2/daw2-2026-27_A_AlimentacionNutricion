-- Al ejecutar este archivo se elimina la base de datos daw2_alimentacion anterior con todos sus datos.
-- Desarrollo de Aplicaciones Web II · Ingeniería Informática
-- Proyecto en grupo: Control de alimentación y nutrición
-- Esquema inicial y datos ficticios.

-- Importar en orden.
SET NAMES utf8mb4;

DROP DATABASE IF EXISTS `daw2_alimentacion`;
CREATE DATABASE `daw2_alimentacion`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `daw2_alimentacion`;

-- 1. Cuentas, especialización de Usuario y perfil privado

-- Usuario — Cuenta común a los cuatro subtipos autenticados.
CREATE TABLE `Usuario` (
  `Usuario_ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Username` VARCHAR(64) NOT NULL,
  `Password` VARCHAR(255) CHARACTER SET ascii COLLATE ascii_bin NOT NULL COMMENT 'Hash bcrypt generado por PHP o Yii2',
  `Activo` TINYINT NOT NULL DEFAULT 1,
  `Email` VARCHAR(254) NOT NULL,
  PRIMARY KEY (`Usuario_ID`),
  UNIQUE KEY `uq_usuario_username` (`Username`),
  UNIQUE KEY `uq_usuario_email` (`Email`),
  CONSTRAINT `ck_usuario_username` CHECK (CHAR_LENGTH(TRIM(`Username`)) > 0),
  CONSTRAINT `ck_usuario_email` CHECK (CHAR_LENGTH(TRIM(`Email`)) > 0),
  CONSTRAINT `ck_usuario_activo` CHECK (`Activo` IN (0, 1)),
  CONSTRAINT `ck_usuario_hash` CHECK (CHAR_LENGTH(`Password`) = 60 AND
    `Password` REGEXP '^[$]2[aby][$](0[4-9]|[12][0-9]|3[01])[$][./A-Za-z0-9]{53}$')
) ENGINE=InnoDB;

-- La aplicación dará de alta la cuenta y su único subtipo en una transacción.
-- La pertenencia a un subtipo es la fuente del rol. El invitado accede sin cuenta.

-- Registrado — Titular de un perfil y de los registros personales del diario.
CREATE TABLE `Registrado` (
  `Usuario_ID` INT UNSIGNED NOT NULL,
  `Descripcion` TEXT NULL,
  PRIMARY KEY (`Usuario_ID`),
  CONSTRAINT `fk_registrado_usuario` FOREIGN KEY (`Usuario_ID`)
    REFERENCES `Usuario` (`Usuario_ID`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- Moderador — Responsable asignado a las publicaciones y comentarios.
CREATE TABLE `Moderador` (
  `Usuario_ID` INT UNSIGNED NOT NULL,
  `Descripcion` TEXT NULL,
  PRIMARY KEY (`Usuario_ID`),
  CONSTRAINT `fk_moderador_usuario` FOREIGN KEY (`Usuario_ID`)
    REFERENCES `Usuario` (`Usuario_ID`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- Nutricionista — Autor de recetas y responsable de ediciones de alimentos.
CREATE TABLE `Nutricionista` (
  `Usuario_ID` INT UNSIGNED NOT NULL,
  `Descripcion` TEXT NULL,
  PRIMARY KEY (`Usuario_ID`),
  CONSTRAINT `fk_nutricionista_usuario` FOREIGN KEY (`Usuario_ID`)
    REFERENCES `Usuario` (`Usuario_ID`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- Super_Administrador — Usuario con permisos generales y responsable de operaciones de gestión.
CREATE TABLE `Super_Administrador` (
  `Usuario_ID` INT UNSIGNED NOT NULL,
  `Descripcion` TEXT NULL,
  PRIMARY KEY (`Usuario_ID`),
  CONSTRAINT `fk_super_administrador_usuario` FOREIGN KEY (`Usuario_ID`)
    REFERENCES `Usuario` (`Usuario_ID`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- Perfil — Ficha privada vinculada a un único registrado. Las mediciones se pueden completar después.
CREATE TABLE `Perfil` (
  `Usuario_ID` INT UNSIGNED NOT NULL,
  `Nacimiento` DATE NULL,
  `Peso` DECIMAL(5,2) NULL COMMENT 'Kilogramos',
  `Altura` DECIMAL(5,2) NULL COMMENT 'Centímetros',
  PRIMARY KEY (`Usuario_ID`),
  CONSTRAINT `fk_perfil_registrado` FOREIGN KEY (`Usuario_ID`)
    REFERENCES `Registrado` (`Usuario_ID`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `ck_perfil_peso` CHECK (`Peso` > 0),
  CONSTRAINT `ck_perfil_altura` CHECK (`Altura` > 0)
) ENGINE=InnoDB;

-- Alergia — Catálogo de alergias que se pueden asociar a un perfil.
CREATE TABLE `Alergia` (
  `Alergia_ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Nombre` VARCHAR(120) NOT NULL,
  PRIMARY KEY (`Alergia_ID`),
  UNIQUE KEY `uq_alergia_nombre` (`Nombre`),
  CONSTRAINT `ck_alergia_nombre` CHECK (CHAR_LENGTH(TRIM(`Nombre`)) > 0)
) ENGINE=InnoDB;

-- Perfil_Alergia — Alergias declaradas en cada perfil.
CREATE TABLE `Perfil_Alergia` (
  `Usuario_ID` INT UNSIGNED NOT NULL,
  `Alergia_ID` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`Usuario_ID`, `Alergia_ID`),
  KEY `ix_perfil_alergia_catalogo` (`Alergia_ID`),
  CONSTRAINT `fk_perfil_alergia_perfil` FOREIGN KEY (`Usuario_ID`)
    REFERENCES `Perfil` (`Usuario_ID`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `fk_perfil_alergia_catalogo` FOREIGN KEY (`Alergia_ID`)
    REFERENCES `Alergia` (`Alergia_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- Preferencia — Catálogo de preferencias que se pueden asociar a un perfil.
CREATE TABLE `Preferencia` (
  `Preferencia_ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Nombre` VARCHAR(120) NOT NULL,
  PRIMARY KEY (`Preferencia_ID`),
  UNIQUE KEY `uq_preferencia_nombre` (`Nombre`),
  CONSTRAINT `ck_preferencia_nombre` CHECK (CHAR_LENGTH(TRIM(`Nombre`)) > 0)
) ENGINE=InnoDB;

-- Perfil_Preferencia — Preferencias declaradas en cada perfil.
CREATE TABLE `Perfil_Preferencia` (
  `Usuario_ID` INT UNSIGNED NOT NULL,
  `Preferencia_ID` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`Usuario_ID`, `Preferencia_ID`),
  KEY `ix_perfil_preferencia_catalogo` (`Preferencia_ID`),
  CONSTRAINT `fk_perfil_preferencia_perfil` FOREIGN KEY (`Usuario_ID`)
    REFERENCES `Perfil` (`Usuario_ID`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `fk_perfil_preferencia_catalogo` FOREIGN KEY (`Preferencia_ID`)
    REFERENCES `Preferencia` (`Preferencia_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- 2. Diario personal y recordatorios

-- En las ocho parejas del apartado 4, la cabecera genera el ID y el detalle lo hereda.
-- La PK compartida admite un solo detalle. El alta de las dos filas es una transacción.

-- Meta_Diaria1 — Asigna la meta a un registrado.
CREATE TABLE `Meta_Diaria1` (
  `Meta_ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Registrado_ID` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`Meta_ID`),
  KEY `ix_meta_diaria1_registrado` (`Registrado_ID`),
  CONSTRAINT `fk_meta_diaria1_registrado` FOREIGN KEY (`Registrado_ID`)
    REFERENCES `Registrado` (`Usuario_ID`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- Meta_Diaria2 — Objetivo y cantidades correspondientes a la fecha indicada.
CREATE TABLE `Meta_Diaria2` (
  `Meta_ID` INT UNSIGNED NOT NULL,
  `Fecha` DATE NOT NULL,
  `Kcal` DECIMAL(8,2) NOT NULL COMMENT 'Kilocalorías del día',
  `Ml` INT NOT NULL COMMENT 'Mililitros de agua del día',
  `Proteina_g` DECIMAL(7,2) NOT NULL,
  `Carbohidratos_g` DECIMAL(7,2) NOT NULL,
  `Grasas_g` DECIMAL(7,2) NOT NULL,
  `Objetivo` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`Meta_ID`),
  KEY `ix_meta_fecha` (`Fecha`),
  CONSTRAINT `fk_meta_diaria2_cabecera` FOREIGN KEY (`Meta_ID`)
    REFERENCES `Meta_Diaria1` (`Meta_ID`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `ck_meta_cantidades` CHECK (`Kcal` >= 0 AND `Ml` >= 0 AND
    `Proteina_g` >= 0 AND `Carbohidratos_g` >= 0 AND `Grasas_g` >= 0),
  CONSTRAINT `ck_meta_objetivo` CHECK (CHAR_LENGTH(TRIM(`Objetivo`)) > 0)
) ENGINE=InnoDB;

-- Actividad_Fisica1 — Identifica al registrado que realiza la actividad.
CREATE TABLE `Actividad_Fisica1` (
  `Actividad_ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Registrado_ID` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`Actividad_ID`),
  KEY `ix_actividad_fisica1_registrado` (`Registrado_ID`),
  CONSTRAINT `fk_actividad_fisica1_registrado` FOREIGN KEY (`Registrado_ID`)
    REFERENCES `Registrado` (`Usuario_ID`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- Actividad_Fisica2 — Sesión de actividad física y mediciones registradas.
CREATE TABLE `Actividad_Fisica2` (
  `Actividad_ID` INT UNSIGNED NOT NULL,
  `Fecha` DATETIME NOT NULL,
  `Duracion` INT NOT NULL COMMENT 'Minutos de actividad',
  `Kcal` DECIMAL(8,2) NOT NULL COMMENT 'Kilocalorías registradas en la sesión',
  PRIMARY KEY (`Actividad_ID`),
  KEY `ix_actividad_fecha` (`Fecha`),
  CONSTRAINT `fk_actividad_fisica2_cabecera` FOREIGN KEY (`Actividad_ID`)
    REFERENCES `Actividad_Fisica1` (`Actividad_ID`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `ck_actividad_duracion` CHECK (`Duracion` > 0),
  CONSTRAINT `ck_actividad_kcal` CHECK (`Kcal` >= 0)
) ENGINE=InnoDB;

-- Recordatorio — Titular del recordatorio. Se conserva el nombre sin sufijo del apartado 4.
CREATE TABLE `Recordatorio` (
  `Recordatorio_ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Registrado_ID` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`Recordatorio_ID`),
  KEY `ix_recordatorio_registrado` (`Registrado_ID`),
  CONSTRAINT `fk_recordatorio_registrado` FOREIGN KEY (`Registrado_ID`)
    REFERENCES `Registrado` (`Usuario_ID`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- Recordatorio2 — Configuración de un aviso a una hora del día.
CREATE TABLE `Recordatorio2` (
  `Recordatorio_ID` INT UNSIGNED NOT NULL,
  `Tipo` VARCHAR(40) NOT NULL COMMENT 'Por ejemplo, agua o comida',
  `Hora` TIME NOT NULL,
  `Activo` TINYINT NOT NULL DEFAULT 1,
  PRIMARY KEY (`Recordatorio_ID`),
  KEY `ix_recordatorio_activo_hora` (`Activo`, `Hora`),
  CONSTRAINT `fk_recordatorio2_cabecera` FOREIGN KEY (`Recordatorio_ID`)
    REFERENCES `Recordatorio` (`Recordatorio_ID`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `ck_recordatorio_tipo` CHECK (CHAR_LENGTH(TRIM(`Tipo`)) > 0),
  CONSTRAINT `ck_recordatorio_hora` CHECK (`Hora` >= '00:00:00' AND `Hora` < '24:00:00'),
  CONSTRAINT `ck_recordatorio_activo` CHECK (`Activo` IN (0, 1))
) ENGINE=InnoDB;

CREATE TABLE `Recordatorio_Visto` (
  `Recordatorio_ID` INT UNSIGNED NOT NULL,
  `Fecha` DATE NOT NULL,
  PRIMARY KEY (`Recordatorio_ID`, `Fecha`),
  CONSTRAINT `fk_recordatorio_visto_detalle` FOREIGN KEY (`Recordatorio_ID`)
    REFERENCES `Recordatorio2` (`Recordatorio_ID`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Consumo_Agua1 — Identifica al registrado que anota la toma de agua.
CREATE TABLE `Consumo_Agua1` (
  `Consumo_ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Registrado_ID` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`Consumo_ID`),
  KEY `ix_consumo_agua1_registrado` (`Registrado_ID`),
  CONSTRAINT `fk_consumo_agua1_registrado` FOREIGN KEY (`Registrado_ID`)
    REFERENCES `Registrado` (`Usuario_ID`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- Consumo_Agua2 — Momento y volumen de una toma de agua.
CREATE TABLE `Consumo_Agua2` (
  `Consumo_ID` INT UNSIGNED NOT NULL,
  `Fecha` DATETIME NOT NULL,
  `Cantidad` INT NOT NULL COMMENT 'Volumen de la toma en mililitros',
  PRIMARY KEY (`Consumo_ID`),
  KEY `ix_consumo_fecha` (`Fecha`),
  CONSTRAINT `fk_consumo_agua2_cabecera` FOREIGN KEY (`Consumo_ID`)
    REFERENCES `Consumo_Agua1` (`Consumo_ID`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `ck_consumo_cantidad` CHECK (`Cantidad` > 0)
) ENGINE=InnoDB;

-- Comida1 — Titular de la comida que se anota en el diario.
CREATE TABLE `Comida1` (
  `Comida_ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Registrado_ID` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`Comida_ID`),
  KEY `ix_comida1_registrado` (`Registrado_ID`),
  CONSTRAINT `fk_comida1_registrado` FOREIGN KEY (`Registrado_ID`)
    REFERENCES `Registrado` (`Usuario_ID`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- Comida2 — Sitúa la comida en el día y en la toma correspondiente.
CREATE TABLE `Comida2` (
  `Comida_ID` INT UNSIGNED NOT NULL,
  `Fecha` DATE NOT NULL,
  `Momento` VARCHAR(50) NOT NULL COMMENT 'Nombre de la toma, por ejemplo, desayuno o cena',
  PRIMARY KEY (`Comida_ID`),
  KEY `ix_comida_fecha` (`Fecha`),
  CONSTRAINT `fk_comida2_cabecera` FOREIGN KEY (`Comida_ID`)
    REFERENCES `Comida1` (`Comida_ID`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `ck_comida_momento` CHECK (CHAR_LENGTH(TRIM(`Momento`)) > 0)
) ENGINE=InnoDB;

-- 3. Comunidad y moderación

-- Cada contenido nace con un moderador asignado. «pendiente» indica que la revisión sigue abierta.

-- Publicacion1 — Autor y moderador asignado a la publicación.
CREATE TABLE `Publicacion1` (
  `Publicacion_ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Registrado_ID` INT UNSIGNED NOT NULL,
  `Moderador_ID` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`Publicacion_ID`),
  KEY `ix_publicacion1_registrado` (`Registrado_ID`),
  KEY `ix_publicacion1_moderador` (`Moderador_ID`),
  CONSTRAINT `fk_publicacion1_registrado` FOREIGN KEY (`Registrado_ID`)
    REFERENCES `Registrado` (`Usuario_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_publicacion1_moderador` FOREIGN KEY (`Moderador_ID`)
    REFERENCES `Moderador` (`Usuario_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- Publicacion2 — Texto y estado de revisión de la publicación.
CREATE TABLE `Publicacion2` (
  `Publicacion_ID` INT UNSIGNED NOT NULL,
  `Fecha` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Titulo` VARCHAR(200) NOT NULL,
  `Contenido` TEXT NOT NULL,
  `Estado` VARCHAR(12) CHARACTER SET ascii COLLATE ascii_bin NOT NULL DEFAULT 'pendiente',
  PRIMARY KEY (`Publicacion_ID`),
  KEY `ix_publicacion_estado_fecha` (`Estado`, `Fecha`),
  CONSTRAINT `fk_publicacion2_cabecera` FOREIGN KEY (`Publicacion_ID`)
    REFERENCES `Publicacion1` (`Publicacion_ID`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `ck_publicacion_estado` CHECK (`Estado` IN ('pendiente', 'aprobado', 'rechazado')),
  CONSTRAINT `ck_publicacion_titulo` CHECK (CHAR_LENGTH(TRIM(`Titulo`)) > 0),
  CONSTRAINT `ck_publicacion_contenido` CHECK (CHAR_LENGTH(TRIM(`Contenido`)) > 0)
) ENGINE=InnoDB;

-- 4. Recetas, alimentos y composición de las comidas

-- Receta1 — Identifica al nutricionista que elabora la receta.
CREATE TABLE `Receta1` (
  `Receta_ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Nutricionista_ID` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`Receta_ID`),
  KEY `ix_receta1_nutricionista` (`Nutricionista_ID`),
  CONSTRAINT `fk_receta1_nutricionista` FOREIGN KEY (`Nutricionista_ID`)
    REFERENCES `Nutricionista` (`Usuario_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- Receta2 — Descripción e instrucciones de la receta.
CREATE TABLE `Receta2` (
  `Receta_ID` INT UNSIGNED NOT NULL,
  `Titulo` VARCHAR(200) NOT NULL,
  `Instrucciones` TEXT NOT NULL,
  `Categoria` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`Receta_ID`),
  KEY `ix_receta_categoria_titulo` (`Categoria`, `Titulo`),
  KEY `ix_receta_titulo` (`Titulo`),
  CONSTRAINT `fk_receta2_cabecera` FOREIGN KEY (`Receta_ID`)
    REFERENCES `Receta1` (`Receta_ID`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `ck_receta_titulo` CHECK (CHAR_LENGTH(TRIM(`Titulo`)) > 0),
  CONSTRAINT `ck_receta_instrucciones` CHECK (CHAR_LENGTH(TRIM(`Instrucciones`)) > 0),
  CONSTRAINT `ck_receta_categoria` CHECK (CHAR_LENGTH(TRIM(`Categoria`)) > 0)
) ENGINE=InnoDB;

CREATE TABLE `Receta_Preferencia` (
  `Receta_ID` INT UNSIGNED NOT NULL,
  `Preferencia_ID` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`Receta_ID`, `Preferencia_ID`),
  KEY `ix_receta_preferencia_catalogo` (`Preferencia_ID`),
  CONSTRAINT `fk_receta_preferencia_receta` FOREIGN KEY (`Receta_ID`)
    REFERENCES `Receta1` (`Receta_ID`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `fk_receta_preferencia_catalogo` FOREIGN KEY (`Preferencia_ID`)
    REFERENCES `Preferencia` (`Preferencia_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- Alimento — Ficha del alimento. Los macronutrientes se expresan en gramos por 100 g.
CREATE TABLE `Alimento` (
  `Alimento_ID` INT UNSIGNED NOT NULL,
  `Nombre` VARCHAR(150) NOT NULL,
  `Grasas_100g` DECIMAL(5,2) NOT NULL,
  `Kcal_100g` DECIMAL(7,2) NOT NULL,
  `Carbohidratos_100g` DECIMAL(5,2) NOT NULL,
  `Proteina_100g` DECIMAL(5,2) NOT NULL,
  PRIMARY KEY (`Alimento_ID`),
  KEY `ix_alimento_nombre` (`Nombre`),
  CONSTRAINT `ck_alimento_nombre` CHECK (CHAR_LENGTH(TRIM(`Nombre`)) > 0),
  CONSTRAINT `ck_alimento_kcal` CHECK (`Kcal_100g` >= 0),
  CONSTRAINT `ck_alimento_macros` CHECK (`Grasas_100g` BETWEEN 0 AND 100 AND
    `Carbohidratos_100g` BETWEEN 0 AND 100 AND `Proteina_100g` BETWEEN 0 AND 100)
) ENGINE=InnoDB;

-- Se_Hace — Relaciona cada comida con las recetas que la componen.
CREATE TABLE `Se_Hace` (
  `Comida_ID` INT UNSIGNED NOT NULL,
  `Receta_ID` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`Comida_ID`, `Receta_ID`),
  KEY `ix_se_hace_receta` (`Receta_ID`),
  CONSTRAINT `fk_se_hace_comida` FOREIGN KEY (`Comida_ID`)
    REFERENCES `Comida1` (`Comida_ID`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `fk_se_hace_receta` FOREIGN KEY (`Receta_ID`)
    REFERENCES `Receta1` (`Receta_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- Se_Cocina — Ingredientes de una receta y cantidad total de cada uno.
CREATE TABLE `Se_Cocina` (
  `Alimento_ID` INT UNSIGNED NOT NULL,
  `Receta_ID` INT UNSIGNED NOT NULL,
  `Cantidad_g` DECIMAL(9,2) NOT NULL COMMENT 'Gramos de este alimento en la receta',
  PRIMARY KEY (`Alimento_ID`, `Receta_ID`),
  KEY `ix_se_cocina_receta` (`Receta_ID`),
  CONSTRAINT `fk_se_cocina_alimento` FOREIGN KEY (`Alimento_ID`)
    REFERENCES `Alimento` (`Alimento_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_se_cocina_receta` FOREIGN KEY (`Receta_ID`)
    REFERENCES `Receta1` (`Receta_ID`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `ck_se_cocina_cantidad` CHECK (`Cantidad_g` > 0)
) ENGINE=InnoDB;

-- Ampliación de comentarios: destino (publicación o receta), autor real y rol visible.
-- Los comentarios siguen pasando por el panel de moderación existente.

-- Comentario1 — Autor y moderador asignado al comentario.
CREATE TABLE `Comentario1` (
  `Comentario_ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Registrado_ID` INT UNSIGNED NOT NULL,
  `Moderador_ID` INT UNSIGNED NOT NULL,
  `Publicacion_ID` INT UNSIGNED NULL,
  `Receta_ID` INT UNSIGNED NULL,
  `Autor_Usuario_ID` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`Comentario_ID`),
  KEY `ix_comentario1_registrado` (`Registrado_ID`),
  KEY `ix_comentario1_moderador` (`Moderador_ID`),
  CONSTRAINT `fk_comentario1_registrado` FOREIGN KEY (`Registrado_ID`)
    REFERENCES `Registrado` (`Usuario_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_comentario1_moderador` FOREIGN KEY (`Moderador_ID`)
    REFERENCES `Moderador` (`Usuario_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_comentario1_publicacion` FOREIGN KEY (`Publicacion_ID`)
    REFERENCES `Publicacion1` (`Publicacion_ID`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `fk_comentario1_receta` FOREIGN KEY (`Receta_ID`)
    REFERENCES `Receta1` (`Receta_ID`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `fk_comentario1_autor` FOREIGN KEY (`Autor_Usuario_ID`)
    REFERENCES `Usuario` (`Usuario_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- Comentario2 — Texto y estado de revisión del comentario.
CREATE TABLE `Comentario2` (
  `Comentario_ID` INT UNSIGNED NOT NULL,
  `Fecha` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Contenido` TEXT NOT NULL,
  `Titulo` VARCHAR(200) NOT NULL,
  `Estado` VARCHAR(12) CHARACTER SET ascii COLLATE ascii_bin NOT NULL DEFAULT 'pendiente',
  PRIMARY KEY (`Comentario_ID`),
  KEY `ix_comentario_estado_fecha` (`Estado`, `Fecha`),
  CONSTRAINT `fk_comentario2_cabecera` FOREIGN KEY (`Comentario_ID`)
    REFERENCES `Comentario1` (`Comentario_ID`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `ck_comentario_estado` CHECK (`Estado` IN ('pendiente', 'aprobado', 'rechazado')),
  CONSTRAINT `ck_comentario_titulo` CHECK (CHAR_LENGTH(TRIM(`Titulo`)) > 0),
  CONSTRAINT `ck_comentario_contenido` CHECK (CHAR_LENGTH(TRIM(`Contenido`)) > 0)
) ENGINE=InnoDB;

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

-- 5. Historial de gestión y edición

-- Fecha distingue operaciones sucesivas entre los mismos participantes.
-- La clave completa evita registrar dos veces una pareja en el mismo instante.

-- Gestiona — Actuaciones de un superadministrador sobre una cuenta.
CREATE TABLE `Gestiona` (
  `Usuario_ID` INT UNSIGNED NOT NULL,
  `Super_Administrador_ID` INT UNSIGNED NOT NULL,
  `Fecha` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`Usuario_ID`, `Super_Administrador_ID`, `Fecha`),
  KEY `ix_gestiona_responsable_fecha` (`Super_Administrador_ID`, `Fecha`),
  CONSTRAINT `fk_gestiona_usuario` FOREIGN KEY (`Usuario_ID`)
    REFERENCES `Usuario` (`Usuario_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_gestiona_super_administrador` FOREIGN KEY (`Super_Administrador_ID`)
    REFERENCES `Super_Administrador` (`Usuario_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- Edita — Ediciones de alimentos realizadas por un nutricionista.
CREATE TABLE `Edita` (
  `Alimento_ID` INT UNSIGNED NOT NULL,
  `Nutricionista_ID` INT UNSIGNED NOT NULL,
  `Fecha` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`Alimento_ID`, `Nutricionista_ID`, `Fecha`),
  KEY `ix_edita_responsable_fecha` (`Nutricionista_ID`, `Fecha`),
  CONSTRAINT `fk_edita_alimento` FOREIGN KEY (`Alimento_ID`)
    REFERENCES `Alimento` (`Alimento_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_edita_nutricionista` FOREIGN KEY (`Nutricionista_ID`)
    REFERENCES `Nutricionista` (`Usuario_ID`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB;

-- 6. Datos ficticios para pruebas de integración
-- El perfil representa a una persona adulta ficticia. Las mediciones y metas
-- sirven para probar formularios y consultas y carecen de finalidad clínica.
START TRANSACTION;

INSERT INTO `Usuario` (`Usuario_ID`, `Username`, `Password`, `Activo`, `Email`) VALUES
    (1, 'registrado',          '$2y$12$EEJkvnOFSA9tpbylZJjNAeONZD3E5AluuVTIciCrMJEO081BxfeVO', 1, 'registrado@example.test'),
    (2, 'moderador',           '$2y$12$AN8vUqvLiGK6zSA.iEYaxuEYb0NJSps8Omd4.cl0Gw3CHhz9AGUXa', 1, 'moderador@example.test'),
    (3, 'nutricionista',       '$2y$12$e/TZfEksVIxQ6arfB14OWuJUrdOOrI5gCV5yUhpTtVxPoe.Puf/s2', 1, 'nutricionista@example.test'),
    (4, 'admin',               '$2y$12$zdejABTcPyrXKO6tNWQQu.1V.H6cqK1yIipUvEqUyZ0ZJUtLEMAnS', 1, 'admin@example.test');

INSERT INTO `Registrado` (`Usuario_ID`, `Descripcion`) VALUES (1, 'Cuenta de prueba para el diario personal.');
INSERT INTO `Moderador` (`Usuario_ID`, `Descripcion`) VALUES (2, 'Cuenta de prueba para revisar la comunidad.');
INSERT INTO `Nutricionista` (`Usuario_ID`, `Descripcion`) VALUES (3, 'Cuenta de prueba para mantener el recetario.');
INSERT INTO `Super_Administrador` (`Usuario_ID`, `Descripcion`) VALUES (4, 'Cuenta de prueba para la gestión de usuarios.');

INSERT INTO `Gestiona` (`Usuario_ID`, `Super_Administrador_ID`, `Fecha`) VALUES
    (1, 4, '2026-03-01 09:00:00.000000'),
    (2, 4, '2026-03-01 09:01:00.000000'),
    (3, 4, '2026-03-01 09:02:00.000000'),
    (4, 4, '2026-03-01 09:03:00.000000'),
    (1, 4, '2026-03-02 10:00:00.000000');

INSERT INTO `Perfil` (`Usuario_ID`, `Nacimiento`, `Peso`, `Altura`) VALUES
    (1, '1988-05-12', 71.40, 172.50);

INSERT INTO `Alergia` (`Alergia_ID`, `Nombre`) VALUES (1, 'Cacahuete'), (2, 'Sésamo');
INSERT INTO `Preferencia` (`Preferencia_ID`, `Nombre`) VALUES (1, 'Cocina mediterránea'), (2, 'Platos fríos');
INSERT INTO `Perfil_Alergia` (`Usuario_ID`, `Alergia_ID`) VALUES (1, 1), (1, 2);
INSERT INTO `Perfil_Preferencia` (`Usuario_ID`, `Preferencia_ID`) VALUES (1, 1), (1, 2);

INSERT INTO `Meta_Diaria1` (`Meta_ID`, `Registrado_ID`) VALUES (1, 1);
INSERT INTO `Meta_Diaria2` (`Meta_ID`, `Fecha`, `Kcal`, `Ml`, `Proteina_g`, `Carbohidratos_g`, `Grasas_g`, `Objetivo`) VALUES
    (1, '2026-03-03', 2000, 1800, 80, 240, 80, 'Comprobar el resumen diario con datos ficticios.');

INSERT INTO `Actividad_Fisica1` (`Actividad_ID`, `Registrado_ID`) VALUES (1, 1);
INSERT INTO `Actividad_Fisica2` (`Actividad_ID`, `Fecha`, `Duracion`, `Kcal`) VALUES
    (1, '2026-03-03 09:00:00', 25, 100);

INSERT INTO `Recordatorio` (`Recordatorio_ID`, `Registrado_ID`) VALUES (1, 1), (2, 1);
INSERT INTO `Recordatorio2` (`Recordatorio_ID`, `Tipo`, `Hora`, `Activo`) VALUES
    (1, 'agua', '10:30:00', 1),
    (2, 'comida', '13:45:00', 0);

INSERT INTO `Consumo_Agua1` (`Consumo_ID`, `Registrado_ID`) VALUES (1, 1), (2, 1);
INSERT INTO `Consumo_Agua2` (`Consumo_ID`, `Fecha`, `Cantidad`) VALUES
    (1, '2026-03-03 10:30:00', 200),
    (2, '2026-03-03 13:30:00', 250);

INSERT INTO `Alimento` (`Alimento_ID`, `Nombre`, `Grasas_100g`, `Kcal_100g`, `Carbohidratos_100g`, `Proteina_100g`) VALUES
    (122316, 'Tomate',       0.20,  18,  3.90, 0.90),
    (171818, 'Pepino',       0.10,  15,  3.60, 0.70),
    (886975, 'Arroz cocido', 0.30, 130, 28.00, 2.70);

INSERT INTO `Edita` (`Alimento_ID`, `Nutricionista_ID`, `Fecha`) VALUES
    (122316, 3, '2026-03-01 10:00:00.000000'),
    (171818, 3, '2026-03-01 10:01:00.000000'),
    (886975, 3, '2026-03-01 10:02:00.000000'),
    (122316, 3, '2026-03-02 11:00:00.000000');

INSERT INTO `Receta1` (`Receta_ID`, `Nutricionista_ID`) VALUES (1, 3), (2, 3);
INSERT INTO `Receta2` (`Receta_ID`, `Titulo`, `Instrucciones`, `Categoria`) VALUES
    (1, 'Ensalada de tomate y pepino', 'Lavar y cortar el tomate y el pepino. Mezclar en un cuenco.', 'Ensalada'),
    (2, 'Arroz con tomate', 'Picar el tomate y mezclarlo con el arroz cocido.', 'Arroz');

INSERT INTO `Receta_Preferencia` (`Receta_ID`, `Preferencia_ID`) VALUES
    (1, 1), (1, 2), (2, 1);

INSERT INTO `Se_Cocina` (`Alimento_ID`, `Receta_ID`, `Cantidad_g`) VALUES
    (122316, 1, 100), (171818, 1, 80),
    (122316, 2,  90), (886975, 2, 120);

INSERT INTO `Comida1` (`Comida_ID`, `Registrado_ID`) VALUES (1, 1), (2, 1);
INSERT INTO `Comida2` (`Comida_ID`, `Fecha`, `Momento`) VALUES
    (1, '2026-03-03', 'comida'), (2, '2026-03-03', 'cena');
INSERT INTO `Se_Hace` (`Comida_ID`, `Receta_ID`) VALUES (1, 1), (1, 2), (2, 2);

INSERT INTO `Publicacion1` (`Publicacion_ID`, `Registrado_ID`, `Moderador_ID`) VALUES (1, 1, 2), (2, 1, 2);
INSERT INTO `Publicacion2` (`Publicacion_ID`, `Fecha`, `Titulo`, `Contenido`, `Estado`) VALUES
    (1, '2026-03-03 15:00:00', 'Ideas para llevar la ensalada', '¿Qué recipiente usáis para llevar el tomate y el pepino?', 'aprobado'),
    (2, '2026-03-04 10:00:00', 'Recetas con arroz', 'Me gustaría compartir otra preparación con arroz.', 'pendiente');

-- Los comentarios ya existentes fueron escritos por sus registrados.
INSERT INTO `Comentario1` (`Comentario_ID`, `Registrado_ID`, `Moderador_ID`, `Autor_Usuario_ID`) VALUES
    (1, 1, 2, 1), (2, 1, 2, 1);
INSERT INTO `Comentario2` (`Comentario_ID`, `Fecha`, `Contenido`, `Titulo`, `Estado`) VALUES
    (1, '2026-03-03 16:00:00', 'He guardado la ensalada en el recetario.', 'Receta guardada', 'aprobado'),
    (2, '2026-03-04 11:00:00', 'He probado a servir el arroz frío.', 'Otra presentación', 'pendiente');

-- Comentarios de prueba asociados a la publicación 1 y a la receta 1.
INSERT INTO `Comentario1` (`Comentario_ID`, `Registrado_ID`, `Moderador_ID`, `Publicacion_ID`, `Receta_ID`, `Autor_Usuario_ID`)
VALUES
    (3, 1, 2, 1, NULL, 1),
    (4, 1, 2, NULL, 1, 1);

INSERT INTO `Comentario2` (`Comentario_ID`, `Fecha`, `Contenido`, `Titulo`, `Estado`)
VALUES
    (3, '2026-03-03 17:00:00', '¿Qué recipiente recomendáis para llevar la ensalada?', 'Comentario', 'aprobado'),
    (4, '2026-03-03 18:00:00', 'La ensalada de tomate y pepino me ha quedado muy bien.', 'Comentario', 'aprobado');

COMMIT;
