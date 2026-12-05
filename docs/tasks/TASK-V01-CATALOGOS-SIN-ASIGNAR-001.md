# TASK-V01-CATALOGOS-SIN-ASIGNAR-001

Estado: **CERRADA FUNCIONALMENTE EN LOCALHOST — VF-SA-1, VF-SA-2 Y VF-SA-3: PASS**. Implementación, Review técnico y migración autorizada completados. El usuario confirmó expresamente las tres VF el 02/12/2026, America/Santiago. Sin staging, commit ni push.

## Cierre funcional confirmado

Confirmación del usuario: «VF-SA-1, VF-SA-2 y VF-SA-3: PASS». Se valida la eliminación de una institución referenciada conservando el grado académico; la edición de ese antecedente preservando Sin asignar o corrigiéndolo por una institución vigente; la exclusión del reemplazo técnico de los selectores; la conservación de un grado al eliminar su título y la protección del registro estructural de Pueblos utilizado para No pertenece. No se ejecutan cambios adicionales en la BD para registrar este cierre.

Las menciones posteriores a VF-SA pendientes son antecedentes de preparación y quedan superadas para estas tres pruebas. Este PASS corresponde a esta Task, no equivale a certificación integral de publicación ni autoriza operaciones Git. Becas CRUD simple y VF-CAT-ESC-1/2/3 tienen sus respectivas confirmaciones PASS documentadas.

## Activación local realizada

Se ejecutó el archivo revisado, SHA-256 11b462cf2c9786ae99ad4e879b2e9534a83476c93aa2ea138d00cf7d2aa2cecc, únicamente en localhost / c1441353_antr_db. Antes: preflight 35/35, mantenimiento HTTP 503 verificado, ausencia de transacciones ajenas activas y respaldo privado actualizado de las 39 tablas con hash y estructura comprobados. No se solicitaron ni expusieron credenciales.

Resultado: **30/30 verificaciones posteriores conformes**. La BD pasa de 39 a 42 tablas por las tres técnicas; nueve valores reservados; doce FK de catálogos RESTRICT y las cinco de Países sin cambios. Las filas originales de las 39 tablas conservaron exactamente sus conteos y hashes de contenido, excluyendo solo los nueve valores técnicos recién creados en los cinco catálogos. No se eliminaron filas originales ni se reasignaron antecedentes: cada una de las doce columnas afectables tiene cero referencias técnicas al activar. La auditoría de eliminaciones está vacía, como corresponde.

Los técnicos están excluidos de opciones de Instituciones/Pueblos/Financiamiento, cuatro tipos de Títulos y ambos de Becas; Pueblos ID 1 continúa protegido. La rutina de migración se eliminó al finalizar. La política HTTP temporal se restauró byte a byte, hash original 765fe82500f254af650a0d06ec25ef42827b36fdf4f581e0fd572c05e8b08cbe; HTTP volvió a 200. .htaccess no queda modificado en Git. No se tocó Ferozo, .env ni ramas remotas.

Evidencia privada: activation-operation.json, activation-source.json y source-verification-backup.json en la carpeta de artefactos indicada abajo. El último archivo referencia el respaldo confidencial actualizado y su SHA-256 8fe27fd031d32d16a9a9d6e440778debfb5ebabb3dd1894f7740b533e67de2a0. Los reportes guardan hashes/conteos, no valores de filas de negocio; el dump privado contiene datos reales y no debe versionarse ni publicarse.

Las referencias posteriores a migración no ejecutada corresponden a la fase anterior de preparación. El requisito de activación para iniciar VF está cumplido. La ejecución correcta no equivale a PASS funcional del usuario ni autoriza staging/commit/push.

El usuario autorizó aplicar la corrección: eliminar elementos de listas sin borrar los registros que los referencian, sustituyendo solo sus FK por Sin asignar. Aprueba el comportamiento funcional propuesto en ADR-004. Base de trabajo: 855277c más los cambios locales de seguridad/UX anteriores, que se conservan y no se dan por cerrados.

Alcance: Instituciones, Pueblos, Títulos, Financiamiento y Nombres de Becas. Países no adquiere CRUD. Servicio común con reasignación transaccional, registro técnico de origen y referencias, barreras RESTRICT, reemplazos por dominio/tipo ocultos de opciones y protección contra nuevas asignaciones manipuladas. Los editores deben preservar una referencia ya retirada o permitir elegir otra real. No se modifican fechas, nombres personales, autorías, guías, permisos ni estado académico.

Se preparará migración para ejecución separada con respaldo y mantenimiento, se probará en base aislada sin datos personales y se presentará Review antes de VF. No se ejecuta DDL ni reasignación de datos en la base real durante la implementación. Sin staging, commit o push.

Inventario de archivos, resultados y dictamen se completarán tras revisar el diff real. El usuario confirmó proteger el registro estructural Pueblos ID 1 utilizado por la opción No pertenece. No podrá editarse/eliminarse como dato normal; no es el reemplazo técnico Sin asignar. La consulta necesaria por los formularios se conserva.

## Implementación y alcance real

35 archivos de este incremento: 31 de aplicación, una migración y tres documentos (ADR-004, esta Task y TASKS). Hay seis archivos de aplicación compartidos con la Task anterior de seguridad/UX, cuyos cambios se preservan; no se atribuye todo su diff contra HEAD a esta política. Permanecen aparte cuatro archivos de aplicación de la Task anterior (act.list.php, confirmDelete.js, crudCsrf.js y Security/CrudCsrf.php), su documento y los cuatro documentos previos de Reportes/diagnóstico. No se modifica .env, configuración de producción, usuarios ni permisos.

| Archivos revisados | Cambio y contrato |
|---|---|
| src/Model/CatalogReferences.php, nuevo | Registro tipado; exclusión de opciones; marca de sistema; protección de Pueblos 1; guardas de asignación; validación de activación, motores y doce FK; transacción de reasignación/eliminación/auditoría; control de actor Admin/Comité y rechazo de transacción anidada. SQL de tablas/columnas exclusivamente desde un mapa interno, valores ligados. |
| src/Model/Institucion.php, Pueblo.php, Titulo.php, Financiamiento.php, Beca.php | DELETE delegado al servicio común. READ de opciones filtra técnicos. UPDATE protege registros técnicos. Se reserva el nombre Sin asignar; Pueblos informa protegido para ID 1. Las respuestas históricas se conservan, con contador/mensaje de referencias conservadas. Beca añade eliminarCatalogo y protege también los métodos internos de aprobación/unificación frente a IDs técnicos. |
| src/Model/Grado.php, Postdoctorado.php, Pasantia.php, Proyecto.php | Guardas antes de CREATE/UPDATE de las FK afectadas; se conserva un valor técnico solo si pertenece a la misma fila actual. SQL, ownership y resto de campos conservados. |
| src/Model/Usuario.php, Docente.php, Estudiante.php | Protección de institución/pueblo en alta, perfil y datos de programa; se respeta No pertenece=ID 1 y las transacciones vigentes. No se tocan credenciales, roles o estados académicos. Instituciones contextuales no pueden crear un nombre técnico reservado. |
| src/Model/Tesis.php | Guardas de Tesis y Cotutela dentro de la transacción previa. La consulta de Cotutela obtiene su PK para verificar preservación del mismo registro; rechazar una nueva referencia técnica revierte también una Tesis recién insertada. |
| ajax/institucion.php, pueblo.php, titulo.php, financiamiento.php, beca.php | Se conservan guards/CSRF. Se reemplaza bloqueo por dependencias/inactivación por eliminación segura; errores controlados, protección de sistema y mensaje de migración pendiente. Becas agrega catalog-delete; alias catalog-inactivate permite actualizar clientes anteriores a la nueva política. Ningún permiso nuevo. |
| ajax/docente.php, grado.php, postdoctorado.php, pasantia.php, proyecto.php, tesis.php | Referencias no seleccionables se rechazan con respuesta de validación controlada. Sin cambiar los contratos de éxito ni los guards de actor/subject. |
| form-doc/footer.php y js/catalogReferences.js, nuevo | Configuración técnica con JSON seguro y helper versionado antes de los consumidores. Trece selectores conocidos, soporte por ID/nombre, texto exterior, limpieza al elegir/cancelar/reset, preservación del payload existente, filtro de opciones tardías. Fuera de esos selectores, comportamiento jQuery previo. Antes de migrar, registro vacío y helper inactivo. |
| form-doc/scripts/beca.js, tesis.js | Becas no reconstruye una opción histórica técnica; Tesis lee instituciones mediante el getter protegido después de FormData nativo para conservar el valor retirado sin introducirlo en el select. |
| js/funcAjax.js, admin/scripts/listas.js | No se ofrecen acciones sobre Pueblos estructural protegido. Becas elimina por catalog-delete con confirmación dentro de página; conserva el CRUD común y errores inline. Sin Más opciones ni nuevos controles. |
| migrations/TASK-V01-CATALOGOS-SIN-ASIGNAR-001.sql | Tres tablas técnicas; nueve reemplazos; nueve cambios CASCADE→RESTRICT. Preflight de motor, triggers, FK esperadas, huérfanos, registro estructural y colisión de nombre reservado. Version=0 impide DELETE hasta terminar. Reejecutable sin duplicar valores ni reasignar datos existentes. |
| ADR-004, esta Task, docs/TASKS.md | Aprobación funcional, concreción física, trazabilidad, pruebas, límites, Review y activación/VF pendientes. |

El diff real consolidado incluye trabajo preexistente y esta política; se revisaron los archivos de aplicación afectados y los nuevos completos, y se conciliaron los consumidores mencionados. No se revierten documentos previos ni se amplía ADR-003. Esta Task sustituye las expectativas anteriores de rechazo por dependencias y de inactivación de Nombres de Becas, solo en las operaciones de catálogo aquí acordadas.

## Integridad, autorización y edición

El servicio bloquea el registro original, verifica que no sea técnico/estructural, localiza el reemplazo correcto por tipo, bloquea las filas referenciadas y actualiza exclusivamente las doce columnas permitidas. Guarda en la misma transacción el registro de catálogo original y las PK afectadas; borra el original y confirma. Cualquier fallo revierte el conjunto. Sin referencias, no modifica filas de negocio y el destino de auditoría queda null. Una FK nueva/no revisada, un motor incompatible, un reemplazo dañado o la migración incompleta impiden la eliminación. No se desactivan comprobaciones FK durante operación/migración en origen.

Admin/Comité conservan gestión global, con identidad de sesión coincidente y CSRF. Docente/Estudiante conservan sus altas contextuales existentes, sin poder asignar técnicos a un nuevo registro. Los guards de asignación no conceden ownership: se ejecutan después de las comprobaciones de actor/subject de cada endpoint. No se devuelven datos personales en el registro técnico del footer. La auditoría reside en la BD; no hay una pantalla nueva ni endpoint público.

Las fichas siguen usando sus JOIN actuales: los reemplazos mantienen las FK válidas y el antecedente visible. CREATE no acepta el ID técnico. En UPDATE, el backend solo conserva ese ID si ya era la referencia de esa misma PK/campo; no convierte vacío en Sin asignar ni acepta transferirlo a otra ficha. El helper muestra una leyenda exterior, mantiene el placeholder real del select y permite corregir por un dato vigente. No crea una option oculta o seleccionable Sin asignar. Se conserva el valor requerido original al escoger una opción real o resetear el formulario. Las pestañas previas a la activación deben cerrarse/recargarse para obtener el registro actualizado.

## Evidencia ejecutada

Carpeta privada fuera de webroot y Git: C:/Users/volca/.codex/visualizations/2026/11/13/01a1d73e-4d1d-7201-8602-25624da60c81/v01-catalogos-escritura/.

Las bases nativas de ensayo tienen prefijo antropologia_catalogos_v01_test_20261202_. Se copiaron solo los 39 esquemas del origen y se generaron filas sintéticas, sin copiar personas/credenciales reales. Desactivar FK fue necesario únicamente en la conexión a la base NUEVA para crear los esquemas en orden; se reactivaron antes de sembrar y probar. Nunca se desactivaron en origen. Los scripts validan nombre y conexión de destino antes de escribir.

- **34/34** en test-native-catalogs.php: migración inicial/repetida, nueve técnicos, doce RESTRICT, DELETE directo restringido, ocho referencias de Instituciones, comparación campo por campo conservando el resto, auditoría, ocultación de opciones, protección, nuevas asignaciones rechazadas, edición de otro campo con valor retirado, otros cuatro catálogos, borrado sin uso, doble borrado y fallo inducido. Se mantuvo visible el Grado con JOIN y ambos campos Sin asignar.
- **128/128** en test-native-endpoints.py: endpoints reales en MariaDB aislado, Admin/Comité, ausencia de permisos/token, token incorrecto, registros técnicos/estructural, CRUD y eliminación con referencia en los cuatro tipos de Títulos y ambos de Becas. Sesiones sintéticas prueban guards del endpoint; no sustituyen el ciclo real de login ni la VF.
- **38/38** en test-model-guards.php: veinte rutas CREATE/UPDATE de modelos rechazan traslado/nueva asignación de técnicos sin alterar datos ni dejar transacciones abiertas; filtros por catálogo/tipo, nombre reservado y conservación del tipo de título/beca.
- **8/8** en test-transaction-catalogs.php: un fallo en Usuario revierte también la modificación previa de Grado, conserva original/auditoría; FK adicional no revisada bloquea todo; transacción externa no se confirma ni revierte; con dos conexiones, una inserción que referencia al padre bloqueado espera y falla por timeout, y un ID retirado se rechaza por FK sin nuevo hijo. No se afirma que esto reproduzca todas las carreras de edición del sistema.
- **6/6** en test-final-gates.php: autorización defensiva del servicio, rechazo de login booleano/roles no coincidentes/sin rol y éxito Admin/Comité, incluida identidad numérica string. Verifica también las barreras finales de motor y metadatos sobre el esquema aislado correcto.
- test-cotutela-guard.php: tres comprobaciones conformes; una Cotutela nueva con institución técnica se rechaza y revierte el INSERT previo de Tesis, sin transacción residual.
- **32/32** en test-retired-ui.cjs: helper real en Edge headless para trece selectores, sin option técnica, preservación del payload/required, opción real, reset, opción tardía y campo ajeno intacto.
- **17/17** en test-becas-browser.cjs: interfaz común real con AJAX simulado; eliminación física de la opción en la simulación, confirmación/cancelación y ausencia de diálogos nativos, tipos y cambio de lista, foco, respuesta tardía, errores inline y móvil. Las referencias reales se validan en MariaDB, no por el mock.
- **3/3** en test-tesis-formdata.cjs: handler real de Tesis con FormData nativo y helper; serializa las dos instituciones retiradas y las reales elegidas sin introducir options técnicas. Formulario sintético y solicitudes sin resolución, sin afirmar ejecución del flujo completo de Tesis.
- verify-final-migration.php: la migración final se reejecuta en la BD aislada manteniendo todos sus checksums, version=1 y nueve técnicos. Se corrigió el conflicto de recrear la FK con el mismo nombre mediante nombres nuevos y se omiten ALTER de FK ya RESTRICT; se comprobó reanudación tras DDL parcial en el ensayo.
- **35/35** preflight-source.php en solo lectura sobre origen: trece tablas InnoDB, doce FK, sin triggers ni huérfanos, PK trazables, sin colisión de nombre reservado, registro estructural correcto y tablas técnicas aún ausentes.
- **111/111 PHP**, **7/7 JS** en final-lint.py; git diff --check conforme e índice vacío. final-lint-results.json registra hashes de aplicación/migración. Los cambios posteriores documentales no alteran esos hashes.

Respaldo de origen: verify-original-and-backup.php generó un dump privado de sus 39 tablas con mysqldump --single-transaction, comprobó que están todas y guardó SHA-256 en source-verification-backup.json. Las 39 tablas conservaron sus checksums frente al inicio del ensayo. No se muestran ni versionan cuerpos de SQL, claves ni datos personales. El archivo de credenciales temporal se eliminó. El respaldo es confidencial y no debe incluirse en el paquete público. No se hizo importación de sus datos reales para estas pruebas; la restauración integral del respaldo nuevo no se ha ejecutado.

## Review y límites

**DICTAMEN: REVIEW TÉCNICO — APROBADO PARA VF**, con ejecución previa de la migración en origen, respaldo verificado y comprobación de activación. No equivale a VF ni publicación aprobadas. Sin migración, los DELETE de estos catálogos fallan de forma controlada, precisamente para no permitir el CASCADE anterior; READ y las altas/ediciones normales siguen disponibles.

Riesgos operativos: DDL tiene commits implícitos y puede quedar parcial; exige mantenimiento, respaldo y revisión del error antes de reintentar. La migración es reejecutable con sus preflights y el servicio permanece cerrado a borrados hasta que todo esté listo. Los guards de edición preservan datos ya retirados; no introducen control de versiones/optimistic locking para todas las ediciones concurrentes de otros módulos. No se certifican producción/Ferozo ni las VF integrales pendientes de cuentas/Tesis. Las propuestas PENDIENTE de Becas conservan el estado anterior y su definición sigue pendiente; no se aprueban automáticamente.

Retorno: no restaurar CASCADE como solución automática ni borrar técnicos referenciados. Ante fallo DML, la operación revierte sola. Ante fallo DDL, mantener aplicación sin escrituras, conservar el error y completar/revisar la migración o restaurar el respaldo en una BD NUEVA y dirigir la configuración a esa copia bajo un procedimiento autorizado. No importar el dump sobre una BD con las tres tablas técnicas parcialmente presentes: quedarían metadatos de reemplazo inconsistentes. No se ejecutó ninguna reversión en origen. La traza permite identificar qué referencias retiró cada operación, pero no habilita un botón Deshacer ni autoriza sobrescribir correcciones posteriores.

## Estado de la activación

Base local: c1441353_antr_db. Archivo ejecutado con autorización: migrations/TASK-V01-CATALOGOS-SIN-ASIGNAR-001.sql. El respaldo, preflight, mantenimiento y validaciones de la sección inicial están completos. No hace falta repetir la importación manualmente ni ejecutarla en las bases de ensayo para activar localhost.

Se comprobó version=1, nueve filas en catalogo_sistema, doce FK RESTRICT de catálogos y conservación de registros de negocio y FK de Países. Siguiente paso: recargar la aplicación con Ctrl+F5 y ejecutar la VF. Los IDs técnicos no se deben introducir manualmente en fichas ni ofrecer en formularios.

## VF posterior a la activación

1. **VF-SA-1 — Institución referenciada por un Grado:** como Admin, crear una institución nueva con nombre VF-SA; registrar un Grado nuevo para un Docente/Estudiante de prueba usando esa institución y un título válido. Anotar fecha/título del antecedente. Eliminar SOLO esa institución de prueba desde Listas predefinidas. El Grado debe seguir visible, con institución Sin asignar, fecha/título conservados y sin eliminar la persona ni sus demás antecedentes.
2. **VF-SA-2 — Edición y opciones:** editar ese Grado y cambiar únicamente la fecha; guardar. Debe conservarse Sin asignar, mostrado fuera del selector. Abrir opciones y confirmar que no aparece Sin asignar. Elegir una institución real de prueba y guardar: debe reemplazar el valor retirado normalmente. Una nueva ficha/antecedente no puede guardarse sin elegir sus opciones requeridas.
3. **VF-SA-3 — Otras listas y protección:** con datos NUEVOS de prueba, comprobar eliminación de una opción sin uso y de un título/beca/fuente con una referencia de prueba; conserva el antecedente y muestra Sin asignar. En Pueblos, el registro estructural ID 1 carece de Editar/Eliminar; no se modificó su valor. Becas mantiene solo CRUD y confirmación dentro de página.

No usar instituciones ni catálogos reales existentes con múltiples referencias para una VF. No probar primero borrado en SQL directo; los controles de FK y manipulación de IDs ya se validaron técnicamente. Confirmación del usuario pendiente: VF-SA-1/2/3 PASS o caso observado. No se autoriza staging/commit/push por la implementación, la migración o el ensayo automatizado.
