-- Ejecutar con respaldo verificado y acceso a la aplicación detenido.
-- Requiere TASK-V01-CATALOGOS-SIN-ASIGNAR-001 aplicada.
-- No elimina nombres, becas ni referencias; retira exclusivamente metadatos del flujo anterior.
-- Si hay nombres no aprobados reales, se detiene para revisión de Admin/Comité.
-- MariaDB 10.4: ALTER TABLE hace commit implícito. Recuperación: respaldo previo completo.
DELIMITER $$
DROP PROCEDURE IF EXISTS migrar_v01_becas_crud_simple$$
CREATE PROCEDURE migrar_v01_becas_crud_simple()
BEGIN
  DECLARE columnas INT DEFAULT 0;
  DECLARE fk_total INT DEFAULT 0;
  DECLARE pendientes INT DEFAULT 0;
  IF @@FOREIGN_KEY_CHECKS <> 1 OR NOT EXISTS (
    SELECT 1 FROM catalogo_politica WHERE id=1 AND version=1
  ) OR (SELECT COUNT(*) FROM catalogo_sistema WHERE catalogo='nombre_beca' AND tipo IN (1,2)) <> 2 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: politica Sin asignar no activa';
  END IF;
  SELECT COUNT(*) INTO columnas FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='nombre_beca'
      AND COLUMN_NAME IN ('estado_catalogo','propuesto_por');
  IF columnas NOT IN (0,2) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: esquema de Becas parcial';
  END IF;
  IF columnas=2 THEN
    -- No convertir propuestas ni nombres retirados en opciones válidas de manera automática.
    -- Se conserva el antiguo registro vacío tipo 0, sin ofrecerlo en formularios.
    SELECT COUNT(*) INTO pendientes FROM nombre_beca n
      WHERE NOT EXISTS (SELECT 1 FROM catalogo_sistema s
        WHERE s.catalogo='nombre_beca' AND s.id_registro=n.id_nom_beca)
      AND n.estado_catalogo <> 'APROBADA'
      AND NOT (n.tipo_beca=0 AND TRIM(n.beca)='');
    IF pendientes > 0 THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: nombres pendientes o inactivos requieren revision previa';
    END IF;
    SELECT COUNT(*) INTO fk_total FROM information_schema.KEY_COLUMN_USAGE
      WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='nombre_beca'
        AND COLUMN_NAME='propuesto_por' AND REFERENCED_TABLE_NAME IS NOT NULL
        AND CONSTRAINT_NAME='fk_nombre_beca_propuesto_por';
    IF fk_total<>1 OR NOT EXISTS (
      SELECT 1 FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE()
        AND TABLE_NAME='nombre_beca' AND CONSTRAINT_NAME='chk_nombre_beca_estado' AND CONSTRAINT_TYPE='CHECK'
    ) THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: restricciones anteriores no reconocidas';
    END IF;
    ALTER TABLE nombre_beca
      DROP FOREIGN KEY fk_nombre_beca_propuesto_por,
      DROP CONSTRAINT chk_nombre_beca_estado,
      DROP COLUMN propuesto_por,
      DROP COLUMN estado_catalogo;
  END IF;
END$$
CALL migrar_v01_becas_crud_simple()$$
DROP PROCEDURE migrar_v01_becas_crud_simple$$
DELIMITER ;
