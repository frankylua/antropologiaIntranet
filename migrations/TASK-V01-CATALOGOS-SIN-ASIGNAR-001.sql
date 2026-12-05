-- TASK-V01-CATALOGOS-SIN-ASIGNAR-001 / ADR-004.
-- PREPARADA: NO ejecutar en origen sin respaldo, mantenimiento y autorización.
-- MariaDB 10.4 / InnoDB. DDL tiene commits implícitos; una falla puede dejar DDL parcial.
-- Reejecutable: no borra filas de negocio. Version=0 bloquea DELETE del servicio hasta terminar.
-- No habilita FOREIGN_KEY_CHECKS=0. No cambia las FK de Países/personas/autores/guías.
DELIMITER $$
DROP PROCEDURE IF EXISTS migrar_v01_catalogos_sin_asignar$$
CREATE PROCEDURE migrar_v01_catalogos_sin_asignar()
BEGIN
 DECLARE nuevo_id INT;
 DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
 IF @@foreign_key_checks<>1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: FOREIGN_KEY_CHECKS debe estar activo'; END IF;
 IF NOT EXISTS(SELECT 1 FROM pueblo WHERE id_pueblo=1 AND TRIM(pueblo)<>'' AND LOWER(TRIM(pueblo))<>'sin asignar') THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: falta Pueblo estructural ID 1'; END IF;
 IF (SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_NAME IN ('institucion','pueblo','titulo_grado','financiamiento','nombre_beca'))<>12 THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: inventario FK de catalogos difiere';
 END IF;
 IF (SELECT COUNT(*) FROM information_schema.TRIGGERS WHERE TRIGGER_SCHEMA=DATABASE() AND EVENT_OBJECT_TABLE IN ('institucion','pueblo','titulo_grado','nombre_beca','financiamiento','usuario','grado_academico','beca','cotutela','pasantia','postdoctorado','proyecto_investigacion','tesis'))<>0 THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: revisar triggers antes de migrar';
 END IF;
 IF (SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('institucion','pueblo','titulo_grado','nombre_beca','financiamiento','usuario','grado_academico','beca','cotutela','pasantia','postdoctorado','proyecto_investigacion','tesis') AND ENGINE='InnoDB')<>13 THEN
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: tablas faltantes o motor incompatible';
 END IF;
 IF (SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='proyecto_investigacion' AND COLUMN_NAME='fuente_financiamiento' AND REFERENCED_TABLE_NAME='financiamiento' AND REFERENCED_COLUMN_NAME='id_financ' AND CONSTRAINT_NAME IN ('fk_financ__proyecto','fk_cat_v01_proyecto_investigacion_fuente_financiamiento'))<>1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: FK inesperada fk_financ__proyecto'; END IF;
 IF EXISTS(SELECT 1 FROM `proyecto_investigacion` c LEFT JOIN `financiamiento` p ON c.`fuente_financiamiento`=p.`id_financ` WHERE c.`fuente_financiamiento` IS NOT NULL AND p.`id_financ` IS NULL) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: referencias huerfanas en proyecto_investigacion.fuente_financiamiento'; END IF;
 IF (SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='beca' AND COLUMN_NAME='inst_beca' AND REFERENCED_TABLE_NAME='institucion' AND REFERENCED_COLUMN_NAME='id_inst' AND CONSTRAINT_NAME IN ('fk_inst_beca','fk_cat_v01_beca_inst_beca'))<>1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: FK inesperada fk_inst_beca'; END IF;
 IF EXISTS(SELECT 1 FROM `beca` c LEFT JOIN `institucion` p ON c.`inst_beca`=p.`id_inst` WHERE c.`inst_beca` IS NOT NULL AND p.`id_inst` IS NULL) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: referencias huerfanas en beca.inst_beca'; END IF;
 IF (SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='cotutela' AND COLUMN_NAME='inst_cot' AND REFERENCED_TABLE_NAME='institucion' AND REFERENCED_COLUMN_NAME='id_inst' AND CONSTRAINT_NAME IN ('fk_institucion_cotutela','fk_cat_v01_cotutela_inst_cot'))<>1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: FK inesperada fk_institucion_cotutela'; END IF;
 IF EXISTS(SELECT 1 FROM `cotutela` c LEFT JOIN `institucion` p ON c.`inst_cot`=p.`id_inst` WHERE c.`inst_cot` IS NOT NULL AND p.`id_inst` IS NULL) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: referencias huerfanas en cotutela.inst_cot'; END IF;
 IF (SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='grado_academico' AND COLUMN_NAME='inst_grado' AND REFERENCED_TABLE_NAME='institucion' AND REFERENCED_COLUMN_NAME='id_inst' AND CONSTRAINT_NAME IN ('fk_instituto_grado','fk_cat_v01_grado_academico_inst_grado'))<>1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: FK inesperada fk_instituto_grado'; END IF;
 IF EXISTS(SELECT 1 FROM `grado_academico` c LEFT JOIN `institucion` p ON c.`inst_grado`=p.`id_inst` WHERE c.`inst_grado` IS NOT NULL AND p.`id_inst` IS NULL) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: referencias huerfanas en grado_academico.inst_grado'; END IF;
 IF (SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pasantia' AND COLUMN_NAME='inst_pasant' AND REFERENCED_TABLE_NAME='institucion' AND REFERENCED_COLUMN_NAME='id_inst' AND CONSTRAINT_NAME IN ('fk_institucion_pasant','fk_cat_v01_pasantia_inst_pasant'))<>1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: FK inesperada fk_institucion_pasant'; END IF;
 IF EXISTS(SELECT 1 FROM `pasantia` c LEFT JOIN `institucion` p ON c.`inst_pasant`=p.`id_inst` WHERE c.`inst_pasant` IS NOT NULL AND p.`id_inst` IS NULL) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: referencias huerfanas en pasantia.inst_pasant'; END IF;
 IF (SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='postdoctorado' AND COLUMN_NAME='inst_postdoc' AND REFERENCED_TABLE_NAME='institucion' AND REFERENCED_COLUMN_NAME='id_inst' AND CONSTRAINT_NAME IN ('fk_inst_postdoc','fk_cat_v01_postdoctorado_inst_postdoc'))<>1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: FK inesperada fk_inst_postdoc'; END IF;
 IF EXISTS(SELECT 1 FROM `postdoctorado` c LEFT JOIN `institucion` p ON c.`inst_postdoc`=p.`id_inst` WHERE c.`inst_postdoc` IS NOT NULL AND p.`id_inst` IS NULL) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: referencias huerfanas en postdoctorado.inst_postdoc'; END IF;
 IF (SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='proyecto_investigacion' AND COLUMN_NAME='inst_proy' AND REFERENCED_TABLE_NAME='institucion' AND REFERENCED_COLUMN_NAME='id_inst' AND CONSTRAINT_NAME IN ('fk_inst__proyecto','fk_cat_v01_proyecto_investigacion_inst_proy'))<>1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: FK inesperada fk_inst__proyecto'; END IF;
 IF EXISTS(SELECT 1 FROM `proyecto_investigacion` c LEFT JOIN `institucion` p ON c.`inst_proy`=p.`id_inst` WHERE c.`inst_proy` IS NOT NULL AND p.`id_inst` IS NULL) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: referencias huerfanas en proyecto_investigacion.inst_proy'; END IF;
 IF (SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='tesis' AND COLUMN_NAME='inst_tesis' AND REFERENCED_TABLE_NAME='institucion' AND REFERENCED_COLUMN_NAME='id_inst' AND CONSTRAINT_NAME IN ('fk_inst_tesis','fk_cat_v01_tesis_inst_tesis'))<>1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: FK inesperada fk_inst_tesis'; END IF;
 IF EXISTS(SELECT 1 FROM `tesis` c LEFT JOIN `institucion` p ON c.`inst_tesis`=p.`id_inst` WHERE c.`inst_tesis` IS NOT NULL AND p.`id_inst` IS NULL) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: referencias huerfanas en tesis.inst_tesis'; END IF;
 IF (SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='usuario' AND COLUMN_NAME='inst_usuario' AND REFERENCED_TABLE_NAME='institucion' AND REFERENCED_COLUMN_NAME='id_inst' AND CONSTRAINT_NAME IN ('fk_institucion_usuario','fk_cat_v01_usuario_inst_usuario'))<>1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: FK inesperada fk_institucion_usuario'; END IF;
 IF EXISTS(SELECT 1 FROM `usuario` c LEFT JOIN `institucion` p ON c.`inst_usuario`=p.`id_inst` WHERE c.`inst_usuario` IS NOT NULL AND p.`id_inst` IS NULL) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: referencias huerfanas en usuario.inst_usuario'; END IF;
 IF (SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='beca' AND COLUMN_NAME='nom_beca' AND REFERENCED_TABLE_NAME='nombre_beca' AND REFERENCED_COLUMN_NAME='id_nom_beca' AND CONSTRAINT_NAME IN ('fk_nombre_beca','fk_cat_v01_beca_nom_beca'))<>1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: FK inesperada fk_nombre_beca'; END IF;
 IF EXISTS(SELECT 1 FROM `beca` c LEFT JOIN `nombre_beca` p ON c.`nom_beca`=p.`id_nom_beca` WHERE c.`nom_beca` IS NOT NULL AND p.`id_nom_beca` IS NULL) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: referencias huerfanas en beca.nom_beca'; END IF;
 IF (SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='usuario' AND COLUMN_NAME='pueblo' AND REFERENCED_TABLE_NAME='pueblo' AND REFERENCED_COLUMN_NAME='id_pueblo' AND CONSTRAINT_NAME IN ('fk_pueblo','fk_cat_v01_usuario_pueblo'))<>1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: FK inesperada fk_pueblo'; END IF;
 IF EXISTS(SELECT 1 FROM `usuario` c LEFT JOIN `pueblo` p ON c.`pueblo`=p.`id_pueblo` WHERE c.`pueblo` IS NOT NULL AND p.`id_pueblo` IS NULL) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: referencias huerfanas en usuario.pueblo'; END IF;
 IF (SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='grado_academico' AND COLUMN_NAME='tit_grado' AND REFERENCED_TABLE_NAME='titulo_grado' AND REFERENCED_COLUMN_NAME='id_titulo' AND CONSTRAINT_NAME IN ('fk_titulo_grado','fk_cat_v01_grado_academico_tit_grado'))<>1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: FK inesperada fk_titulo_grado'; END IF;
 IF EXISTS(SELECT 1 FROM `grado_academico` c LEFT JOIN `titulo_grado` p ON c.`tit_grado`=p.`id_titulo` WHERE c.`tit_grado` IS NOT NULL AND p.`id_titulo` IS NULL) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: referencias huerfanas en grado_academico.tit_grado'; END IF;
 CREATE TABLE IF NOT EXISTS catalogo_sistema (
  catalogo VARCHAR(32) NOT NULL,tipo SMALLINT NOT NULL,id_registro INT NOT NULL,
  PRIMARY KEY(catalogo,tipo),UNIQUE KEY uq_catalogo_sistema_id(catalogo,id_registro)
 ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
 CREATE TABLE IF NOT EXISTS catalogo_politica (id TINYINT NOT NULL PRIMARY KEY,version INT NOT NULL) ENGINE=InnoDB;
 INSERT INTO catalogo_politica(id,version) VALUES(1,0) ON DUPLICATE KEY UPDATE version=0;
 CREATE TABLE IF NOT EXISTS catalogo_eliminacion (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,catalogo VARCHAR(32) NOT NULL,
  origen_id INT NOT NULL,destino_id INT NULL,actor_login INT NOT NULL,
  fecha TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  original_json LONGTEXT NOT NULL,referencias_json LONGTEXT NOT NULL,
  CONSTRAINT chk_catalogo_original_json CHECK(JSON_VALID(original_json)),
  CONSTRAINT chk_catalogo_referencias_json CHECK(JSON_VALID(referencias_json))
 ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
 IF (SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('catalogo_sistema','catalogo_politica','catalogo_eliminacion') AND ENGINE='InnoDB')<>3 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: tablas tecnicas incompatibles'; END IF;
 IF EXISTS(SELECT 1 FROM `institucion` c WHERE LOWER(TRIM(c.`inst`))='sin asignar' AND NOT EXISTS(SELECT 1 FROM catalogo_sistema s WHERE s.catalogo='institucion' AND s.id_registro=c.`id_inst`)) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: nombre reservado existente en institucion'; END IF;
 IF EXISTS(SELECT 1 FROM `pueblo` c WHERE LOWER(TRIM(c.`pueblo`))='sin asignar' AND NOT EXISTS(SELECT 1 FROM catalogo_sistema s WHERE s.catalogo='pueblo' AND s.id_registro=c.`id_pueblo`)) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: nombre reservado existente en pueblo'; END IF;
 IF EXISTS(SELECT 1 FROM `titulo_grado` c WHERE LOWER(TRIM(c.`tit_grado`))='sin asignar' AND NOT EXISTS(SELECT 1 FROM catalogo_sistema s WHERE s.catalogo='titulo_grado' AND s.id_registro=c.`id_titulo`)) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: nombre reservado existente en titulo_grado'; END IF;
 IF EXISTS(SELECT 1 FROM `financiamiento` c WHERE LOWER(TRIM(c.`financiamiento`))='sin asignar' AND NOT EXISTS(SELECT 1 FROM catalogo_sistema s WHERE s.catalogo='financiamiento' AND s.id_registro=c.`id_financ`)) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: nombre reservado existente en financiamiento'; END IF;
 IF EXISTS(SELECT 1 FROM `nombre_beca` c WHERE LOWER(TRIM(c.`beca`))='sin asignar' AND NOT EXISTS(SELECT 1 FROM catalogo_sistema s WHERE s.catalogo='nombre_beca' AND s.id_registro=c.`id_nom_beca`)) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: nombre reservado existente en nombre_beca'; END IF;
 IF (SELECT DELETE_RULE FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME='proyecto_investigacion' AND CONSTRAINT_NAME IN ('fk_financ__proyecto','fk_cat_v01_proyecto_investigacion_fuente_financiamiento'))<>'RESTRICT' THEN
  ALTER TABLE `proyecto_investigacion` DROP FOREIGN KEY `fk_financ__proyecto`, ADD CONSTRAINT `fk_cat_v01_proyecto_investigacion_fuente_financiamiento` FOREIGN KEY (`fuente_financiamiento`) REFERENCES `financiamiento`(`id_financ`) ON DELETE RESTRICT ON UPDATE CASCADE;
 END IF;
 IF (SELECT DELETE_RULE FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME='beca' AND CONSTRAINT_NAME IN ('fk_inst_beca','fk_cat_v01_beca_inst_beca'))<>'RESTRICT' THEN
  ALTER TABLE `beca` DROP FOREIGN KEY `fk_inst_beca`, ADD CONSTRAINT `fk_cat_v01_beca_inst_beca` FOREIGN KEY (`inst_beca`) REFERENCES `institucion`(`id_inst`) ON DELETE RESTRICT ON UPDATE CASCADE;
 END IF;
 IF (SELECT DELETE_RULE FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME='cotutela' AND CONSTRAINT_NAME IN ('fk_institucion_cotutela','fk_cat_v01_cotutela_inst_cot'))<>'RESTRICT' THEN
  ALTER TABLE `cotutela` DROP FOREIGN KEY `fk_institucion_cotutela`, ADD CONSTRAINT `fk_cat_v01_cotutela_inst_cot` FOREIGN KEY (`inst_cot`) REFERENCES `institucion`(`id_inst`) ON DELETE RESTRICT ON UPDATE CASCADE;
 END IF;
 IF (SELECT DELETE_RULE FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME='grado_academico' AND CONSTRAINT_NAME IN ('fk_instituto_grado','fk_cat_v01_grado_academico_inst_grado'))<>'RESTRICT' THEN
  ALTER TABLE `grado_academico` DROP FOREIGN KEY `fk_instituto_grado`, ADD CONSTRAINT `fk_cat_v01_grado_academico_inst_grado` FOREIGN KEY (`inst_grado`) REFERENCES `institucion`(`id_inst`) ON DELETE RESTRICT ON UPDATE CASCADE;
 END IF;
 IF (SELECT DELETE_RULE FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME='pasantia' AND CONSTRAINT_NAME IN ('fk_institucion_pasant','fk_cat_v01_pasantia_inst_pasant'))<>'RESTRICT' THEN
  ALTER TABLE `pasantia` DROP FOREIGN KEY `fk_institucion_pasant`, ADD CONSTRAINT `fk_cat_v01_pasantia_inst_pasant` FOREIGN KEY (`inst_pasant`) REFERENCES `institucion`(`id_inst`) ON DELETE RESTRICT ON UPDATE CASCADE;
 END IF;
 IF (SELECT DELETE_RULE FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME='postdoctorado' AND CONSTRAINT_NAME IN ('fk_inst_postdoc','fk_cat_v01_postdoctorado_inst_postdoc'))<>'RESTRICT' THEN
  ALTER TABLE `postdoctorado` DROP FOREIGN KEY `fk_inst_postdoc`, ADD CONSTRAINT `fk_cat_v01_postdoctorado_inst_postdoc` FOREIGN KEY (`inst_postdoc`) REFERENCES `institucion`(`id_inst`) ON DELETE RESTRICT ON UPDATE CASCADE;
 END IF;
 IF (SELECT DELETE_RULE FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME='proyecto_investigacion' AND CONSTRAINT_NAME IN ('fk_inst__proyecto','fk_cat_v01_proyecto_investigacion_inst_proy'))<>'RESTRICT' THEN
  ALTER TABLE `proyecto_investigacion` DROP FOREIGN KEY `fk_inst__proyecto`, ADD CONSTRAINT `fk_cat_v01_proyecto_investigacion_inst_proy` FOREIGN KEY (`inst_proy`) REFERENCES `institucion`(`id_inst`) ON DELETE RESTRICT ON UPDATE CASCADE;
 END IF;
 IF (SELECT DELETE_RULE FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME='tesis' AND CONSTRAINT_NAME IN ('fk_inst_tesis','fk_cat_v01_tesis_inst_tesis'))<>'RESTRICT' THEN
  ALTER TABLE `tesis` DROP FOREIGN KEY `fk_inst_tesis`, ADD CONSTRAINT `fk_cat_v01_tesis_inst_tesis` FOREIGN KEY (`inst_tesis`) REFERENCES `institucion`(`id_inst`) ON DELETE RESTRICT ON UPDATE CASCADE;
 END IF;
 IF (SELECT DELETE_RULE FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME='usuario' AND CONSTRAINT_NAME IN ('fk_institucion_usuario','fk_cat_v01_usuario_inst_usuario'))<>'RESTRICT' THEN
  ALTER TABLE `usuario` DROP FOREIGN KEY `fk_institucion_usuario`, ADD CONSTRAINT `fk_cat_v01_usuario_inst_usuario` FOREIGN KEY (`inst_usuario`) REFERENCES `institucion`(`id_inst`) ON DELETE RESTRICT ON UPDATE CASCADE;
 END IF;
 IF (SELECT DELETE_RULE FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME='beca' AND CONSTRAINT_NAME IN ('fk_nombre_beca','fk_cat_v01_beca_nom_beca'))<>'RESTRICT' THEN
  ALTER TABLE `beca` DROP FOREIGN KEY `fk_nombre_beca`, ADD CONSTRAINT `fk_cat_v01_beca_nom_beca` FOREIGN KEY (`nom_beca`) REFERENCES `nombre_beca`(`id_nom_beca`) ON DELETE RESTRICT ON UPDATE CASCADE;
 END IF;
 IF (SELECT DELETE_RULE FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME='usuario' AND CONSTRAINT_NAME IN ('fk_pueblo','fk_cat_v01_usuario_pueblo'))<>'RESTRICT' THEN
  ALTER TABLE `usuario` DROP FOREIGN KEY `fk_pueblo`, ADD CONSTRAINT `fk_cat_v01_usuario_pueblo` FOREIGN KEY (`pueblo`) REFERENCES `pueblo`(`id_pueblo`) ON DELETE RESTRICT ON UPDATE CASCADE;
 END IF;
 IF (SELECT DELETE_RULE FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME='grado_academico' AND CONSTRAINT_NAME IN ('fk_titulo_grado','fk_cat_v01_grado_academico_tit_grado'))<>'RESTRICT' THEN
  ALTER TABLE `grado_academico` DROP FOREIGN KEY `fk_titulo_grado`, ADD CONSTRAINT `fk_cat_v01_grado_academico_tit_grado` FOREIGN KEY (`tit_grado`) REFERENCES `titulo_grado`(`id_titulo`) ON DELETE RESTRICT ON UPDATE CASCADE;
 END IF;
 START TRANSACTION;
 IF NOT EXISTS(SELECT 1 FROM catalogo_sistema WHERE catalogo='institucion' AND tipo=0) THEN
  INSERT INTO `institucion`(inst) VALUES('Sin asignar');
  SET nuevo_id=LAST_INSERT_ID();
  INSERT INTO catalogo_sistema(catalogo,tipo,id_registro) VALUES('institucion',0,nuevo_id);
 END IF;
 IF NOT EXISTS(SELECT 1 FROM catalogo_sistema s JOIN `institucion` c ON c.`id_inst`=s.id_registro WHERE s.catalogo='institucion' AND s.tipo=0) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: reemplazo tecnico incompleto'; END IF;
 IF NOT EXISTS(SELECT 1 FROM catalogo_sistema WHERE catalogo='pueblo' AND tipo=0) THEN
  INSERT INTO `pueblo`(pueblo) VALUES('Sin asignar');
  SET nuevo_id=LAST_INSERT_ID();
  INSERT INTO catalogo_sistema(catalogo,tipo,id_registro) VALUES('pueblo',0,nuevo_id);
 END IF;
 IF NOT EXISTS(SELECT 1 FROM catalogo_sistema s JOIN `pueblo` c ON c.`id_pueblo`=s.id_registro WHERE s.catalogo='pueblo' AND s.tipo=0) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: reemplazo tecnico incompleto'; END IF;
 IF NOT EXISTS(SELECT 1 FROM catalogo_sistema WHERE catalogo='financiamiento' AND tipo=0) THEN
  INSERT INTO `financiamiento`(financiamiento) VALUES('Sin asignar');
  SET nuevo_id=LAST_INSERT_ID();
  INSERT INTO catalogo_sistema(catalogo,tipo,id_registro) VALUES('financiamiento',0,nuevo_id);
 END IF;
 IF NOT EXISTS(SELECT 1 FROM catalogo_sistema s JOIN `financiamiento` c ON c.`id_financ`=s.id_registro WHERE s.catalogo='financiamiento' AND s.tipo=0) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: reemplazo tecnico incompleto'; END IF;
 IF NOT EXISTS(SELECT 1 FROM catalogo_sistema WHERE catalogo='titulo_grado' AND tipo=1) THEN
  INSERT INTO `titulo_grado`(tit_grado,tipo_grado) VALUES('Sin asignar',1);
  SET nuevo_id=LAST_INSERT_ID();
  INSERT INTO catalogo_sistema(catalogo,tipo,id_registro) VALUES('titulo_grado',1,nuevo_id);
 END IF;
 IF NOT EXISTS(SELECT 1 FROM catalogo_sistema s JOIN `titulo_grado` c ON c.`id_titulo`=s.id_registro WHERE s.catalogo='titulo_grado' AND s.tipo=1) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: reemplazo tecnico incompleto'; END IF;
 IF NOT EXISTS(SELECT 1 FROM catalogo_sistema WHERE catalogo='titulo_grado' AND tipo=2) THEN
  INSERT INTO `titulo_grado`(tit_grado,tipo_grado) VALUES('Sin asignar',2);
  SET nuevo_id=LAST_INSERT_ID();
  INSERT INTO catalogo_sistema(catalogo,tipo,id_registro) VALUES('titulo_grado',2,nuevo_id);
 END IF;
 IF NOT EXISTS(SELECT 1 FROM catalogo_sistema s JOIN `titulo_grado` c ON c.`id_titulo`=s.id_registro WHERE s.catalogo='titulo_grado' AND s.tipo=2) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: reemplazo tecnico incompleto'; END IF;
 IF NOT EXISTS(SELECT 1 FROM catalogo_sistema WHERE catalogo='titulo_grado' AND tipo=3) THEN
  INSERT INTO `titulo_grado`(tit_grado,tipo_grado) VALUES('Sin asignar',3);
  SET nuevo_id=LAST_INSERT_ID();
  INSERT INTO catalogo_sistema(catalogo,tipo,id_registro) VALUES('titulo_grado',3,nuevo_id);
 END IF;
 IF NOT EXISTS(SELECT 1 FROM catalogo_sistema s JOIN `titulo_grado` c ON c.`id_titulo`=s.id_registro WHERE s.catalogo='titulo_grado' AND s.tipo=3) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: reemplazo tecnico incompleto'; END IF;
 IF NOT EXISTS(SELECT 1 FROM catalogo_sistema WHERE catalogo='titulo_grado' AND tipo=4) THEN
  INSERT INTO `titulo_grado`(tit_grado,tipo_grado) VALUES('Sin asignar',4);
  SET nuevo_id=LAST_INSERT_ID();
  INSERT INTO catalogo_sistema(catalogo,tipo,id_registro) VALUES('titulo_grado',4,nuevo_id);
 END IF;
 IF NOT EXISTS(SELECT 1 FROM catalogo_sistema s JOIN `titulo_grado` c ON c.`id_titulo`=s.id_registro WHERE s.catalogo='titulo_grado' AND s.tipo=4) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: reemplazo tecnico incompleto'; END IF;
 IF NOT EXISTS(SELECT 1 FROM catalogo_sistema WHERE catalogo='nombre_beca' AND tipo=1) THEN
  INSERT INTO `nombre_beca`(beca,tipo_beca,estado_catalogo,propuesto_por) VALUES('Sin asignar',1,'INACTIVA',NULL);
  SET nuevo_id=LAST_INSERT_ID();
  INSERT INTO catalogo_sistema(catalogo,tipo,id_registro) VALUES('nombre_beca',1,nuevo_id);
 END IF;
 IF NOT EXISTS(SELECT 1 FROM catalogo_sistema s JOIN `nombre_beca` c ON c.`id_nom_beca`=s.id_registro WHERE s.catalogo='nombre_beca' AND s.tipo=1) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: reemplazo tecnico incompleto'; END IF;
 IF NOT EXISTS(SELECT 1 FROM catalogo_sistema WHERE catalogo='nombre_beca' AND tipo=2) THEN
  INSERT INTO `nombre_beca`(beca,tipo_beca,estado_catalogo,propuesto_por) VALUES('Sin asignar',2,'INACTIVA',NULL);
  SET nuevo_id=LAST_INSERT_ID();
  INSERT INTO catalogo_sistema(catalogo,tipo,id_registro) VALUES('nombre_beca',2,nuevo_id);
 END IF;
 IF NOT EXISTS(SELECT 1 FROM catalogo_sistema s JOIN `nombre_beca` c ON c.`id_nom_beca`=s.id_registro WHERE s.catalogo='nombre_beca' AND s.tipo=2) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: reemplazo tecnico incompleto'; END IF;
 IF (SELECT COUNT(*) FROM catalogo_sistema)<>9 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Detener: registros tecnicos inesperados'; END IF;
 UPDATE catalogo_politica SET version=1 WHERE id=1;
 COMMIT;
END$$
CALL migrar_v01_catalogos_sin_asignar()$$
DROP PROCEDURE migrar_v01_catalogos_sin_asignar$$
DELIMITER ;
-- Verificar: version=1, nueve filas tecnicas y todas las FK de catalogos RESTRICT.
SELECT version FROM catalogo_politica WHERE id=1;
SELECT catalogo,tipo,id_registro FROM catalogo_sistema ORDER BY catalogo,tipo;
-- Retorno: conservar respaldo y registro de reasignaciones. No restaurar CASCADE automaticamente.
-- No borrar filas tecnicas mientras haya referencias ni intentar revertir una eliminacion con solo conteos.
