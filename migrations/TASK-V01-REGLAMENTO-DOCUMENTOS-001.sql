-- ALC-V01-REG-01. Ejecutar en la base elegida solo después de autorización y respaldo.
-- Precondiciones: reglamento VACÍA, con id_regl/arch_regl; documento INT/InnoDB.
-- Si hay filas, detener: las rutas antiguas requerirían revisión separada, no conversión implícita.
-- Adapta la tabla vacía existente; conserva su PK y no escribe filas.
-- DDL MySQL tiene commit implícito. No repetir si las columnas ya existen.
ALTER TABLE `reglamento`
  MODIFY `arch_regl` varchar(45) NULL DEFAULT NULL,
  ADD `titulo` varchar(180) NOT NULL,
  ADD `id_documento` int(11) NOT NULL,
  ADD `fecha_creacion` datetime NOT NULL DEFAULT current_timestamp(),
  ADD UNIQUE KEY `uq_reglamento_documento` (`id_documento`),
  ADD CONSTRAINT `fk_reglamento_documento` FOREIGN KEY (`id_documento`)
    REFERENCES `documento` (`id_documento`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `chk_reglamento_titulo` CHECK (char_length(trim(`titulo`)) BETWEEN 1 AND 180),
  CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
