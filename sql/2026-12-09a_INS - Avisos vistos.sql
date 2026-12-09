USE `daw2_alimentacion`;

CREATE TABLE IF NOT EXISTS `Recordatorio_Visto` (
    `Recordatorio_ID` INT UNSIGNED NOT NULL,
    `Fecha` DATE NOT NULL,
    PRIMARY KEY (`Recordatorio_ID`, `Fecha`),
    CONSTRAINT `fk_recordatorio_visto_detalle` FOREIGN KEY (`Recordatorio_ID`)
        REFERENCES `Recordatorio2` (`Recordatorio_ID`) ON DELETE CASCADE
) ENGINE=InnoDB;
