# TASK-V01-BECAS-CRUD-SIMPLE-001

Estado: **CERRADA FUNCIONALMENTE EN LOCALHOST — VF-BS-1, VF-BS-2 Y VF-BS-3: PASS**. El usuario autorizó expresamente la migración y confirmó las tres VF el 02/12/2026, America/Santiago. Review técnico aprobado, migración aplicada y validación funcional del usuario completada. Sin staging, commit ni push.

## Cierre funcional confirmado

Confirmación expresa del usuario: «VF-BS-1, VF-BS-2 y VF-BS-3: PASS». Quedan validadas el alta contextual de nombres sin aprobación intermedia, la administración por Admin/Comité y la eliminación conservando antecedentes como Sin asignar. Las instrucciones y estados pendientes de VF que aparecen más abajo son antecedentes de preparación y quedan superados para estas tres pruebas. Este PASS cierra esta Task; no declara aprobadas automáticamente otras VF de seguridad, listas o Sin asignar ni autoriza staging, commit, push o publicación.

## Activación local realizada

Se ejecutó únicamente en localhost / c1441353_antr_db con la autorización expresa indicada. Preflight 10/10; mantenimiento HTTP 503 comprobado; ausencia de transacciones ajenas activas; respaldo completo actualizado de 42 tablas, estructura y SHA-256 verificados. El respaldo privado conserva los valores anteriores de las columnas retiradas y no se publica ni versiona.

Archivo aplicado SHA-256: dbc617f91299d2ea20df0898e8d68034a17e4ddd28626acaba974a82ff168e45. Respaldo SHA-256: d5f6107adfff707db1389a1f6b72174965663a38cbd56a219f2b46c9e781bd77. Rutas y metadatos privados en source-verification-backup.json de la carpeta de evidencia.

Resultado: **25/25 verificaciones posteriores conformes**. nombre_beca queda con id_nom_beca, beca y tipo_beca; se retiran estado_catalogo/propuesto_por, la FK del proponente y el CHECK anterior. Las filas de nombre_beca conservan exactamente sus ID/nombre/tipo; las otras 41 tablas conservan todos sus valores y esquemas. Se mantienen todas las restantes FK y sus reglas, los nueve reemplazos técnicos, la política activa y el mismo conjunto de opciones disponibles. No hay huérfanos en las doce referencias de catálogos. Los dos técnicos siguen ocultos y el antiguo registro vacío permanece fuera de las opciones. La rutina temporal se retiró al finalizar.

Antes de la activación se encontró un nombre APROBADO con proponente histórico (ID 19, sin referencias); se revisó y corrigió el preflight para no confundir ese metadato con una aprobación pendiente. El ensayo aislado 25/25 se repitió incluyendo un aprobado con proponente antes de ejecutar el SQL revisado. No se actualizó el estado ni se borró el nombre; el respaldo conserva el metadato retirado. Los nombres pendientes/inactivos reales continúan bloqueando la migración.

.htaccess se restauró byte a byte (SHA-256 765fe82500f254af650a0d06ec25ef42827b36fdf4f581e0fd572c05e8b08cbe) y HTTP volvió a 200. No se modificaron .env ni Ferozo. No hubo staging/commit/push. Evidencia: activation-before.json, activation-source.json, activation-operation.json y source-verification-backup.json, en la carpeta privada de esta Task. Los apartados que indican migración pendiente describen la fase de preparación y quedan superados por esta activación autorizada.

Validación posterior completada: el usuario confirmó VF-BS-1/2/3 PASS tras la activación. Se conserva el detalle de pruebas al final como trazabilidad.

## Decisión del usuario

Se retira el circuito de propuestas/aprobación de Nombres de Becas y se preparan para eliminar `estado_catalogo` y `propuesto_por`. La aclaración posterior prevalece sobre la interpretación inicial de administración exclusiva de altas: «cualquiera podra crear nombres en las listas de los formularios admin organizan los nombres realizando los crud y dejando sin asignar cuando un nombre no corresponde».

Los usuarios con acceso al formulario pueden aportar nombres al registrar sus antecedentes; las altas quedan disponibles sin aprobación intermedia. Admin y Comité conservan el CRUD global. La aportación contextual no concede edición/eliminación global, acceso a fichas ajenas ni acceso anónimo. Se conservan las altas contextuales existentes de otras listas; esta Task no agrega nuevos CRUD a catálogos fijos ni altera los permisos de otros módulos. Becas corresponde a fichas de Estudiante: el rol Docente por sí solo no adquiere acceso a una ficha de Estudiante.

El usuario indicó conservar para revisión los pendientes/inactivos existentes. La inspección de origen encontró diez nombres aprobados, ningún pendiente y un antiguo registro vacío (ID 17, tipo 0, sin referencias), además de los dos reemplazos técnicos. El registro vacío se conserva y se excluye por tipo/nombre de opciones válidas. La migración se detiene si encuentra nombres pendientes/inactivos reales sin resolver: no los aprueba ni elimina automáticamente. Los metadatos retirados deben quedar conservados en el respaldo previo completo.

## Trazabilidad de este incremento

Ocho archivos: cuatro de aplicación, una migración y tres documentos. Los cuatro de aplicación ya estaban modificados por las Tasks de seguridad/UX y Sin asignar; sus cambios anteriores se conservan. El diff total contra HEAD incluye esas Tasks y documentos de Reportes, y no debe atribuirse íntegramente a este incremento.

| Archivo | Resultado revisado |
|---|---|
| src/Model/Beca.php | Elimina constantes y métodos de propuesta, aprobación, inactivación y unificación. Crear nombres desde una ficha y guardar el antecedente usa una sola transacción; reutiliza nombres equivalentes del mismo tipo, conserva separación Interna/Externa y revierte ambos cambios si falla el antecedente. Admite alta contextual también al editar, valida propietario bajo bloqueo y trata datos idénticos como operación sin cambios. Retiene guardas de Sin asignar. Compatibilidad transitoria detecta la columna antigua para insertar APROBADA y filtrar entradas sin revisar antes del DDL; tras el DDL no usa columnas retiradas. |
| ajax/beca.php | Mantiene identidad, perfil vigente, ownership y CSRF. Admite nuevo nombre en alta/edición para actores autorizados a la ficha. Retira operaciones catalog-approve/unify/inactivate; devuelve operación inválida sin escrituras. CRUD global permanece exclusivo de Admin/Comité. Listado/opciones ya no devuelve proponente ni estados. Rechaza nombres no textuales y nombre+ID simultáneos. |
| form-doc/scripts/beca.js | «Agregar un nombre de beca» disponible en alta/edición de la ficha para actores autorizados; sin etiquetas de propuesta o pendiente. Mantiene selección por tipo, validaciones de nombre/fechas, CSRF y protección de referencia retirada. Footer ya versiona este JS mediante filemtime. |
| admin/scripts/listas.js | Retira las etiquetas de estado del CRUD común. Conserva Agregar/Editar/Eliminar, foco, tipo según menú y modal interno; nombres mediante text(), sin insertar HTML del usuario. act.list.php ya versiona este JS mediante filemtime. |
| migrations/TASK-V01-BECAS-CRUD-SIMPLE-001.sql | Preflight exige política Sin asignar activa y reemplazos por tipo; bloquea revisión pendiente y esquema parcial. Un ALTER retira FK del proponente, CHECK de estados y las dos columnas. Conserva ID/nombre/tipo y todas las referencias. Reejecutable, sin tablas nuevas ni cambios de filas de negocio. |
| docs/tasks/TASK-V01-BECAS-CRUD-SIMPLE-001.md | Decisión, alcance, evidencia, límites, dictamen, activación y VF. |
| docs/TASKS.md | Estado actual y sustitución explícita de notas históricas sobre propuestas aún activas. |
| docs/architecture/ADR-004-ELIMINACION-CATALOGOS-SIN-ASIGNAR.md | Referencia al nuevo acuerdo de alta contextual y retirada del circuito de aprobación. |

## Evidencia y revisión

BD MariaDB de prueba creada con estructura y datos exclusivamente sintéticos; sin copiar filas de origen. Evidencia privada en C:/Users/volca/.codex/visualizations/2026/11/13/01a1d73e-4d1d-7201-8602-25624da60c81/v01-becas-crud-simple.

- Modelo/migración: **25/25**. Compatibilidad anterior/posterior al DDL, alta contextual, disponibilidad global, equivalencia por tipo, rollback por fallo del antecedente, bloqueo de pendientes e inactivos sin mutaciones, conservación de todas las filas/relaciones, retiro de columnas, reejecución, edición y operación sin cambios, propietario incorrecto, reserva técnica y eliminación por Comité conservando beca y demás campos. La migración anterior de Sin asignar también pudo reejecutarse sin alteraciones después del nuevo DDL.
- Endpoints reales con sesiones sintéticas: **26/26**. Alta contextual y selección para Estudiante/Admin/Comité; CRUD global reservado; CSRF ausente/incorrecto; propietario ajeno; anónimo; operaciones retiradas; duplicados; entrada no textual; nombre reservado; nombre+ID simultáneos; renombrado y borrado seguro. Sin transacciones abiertas ni errores PHP.
- Edge headless, formularios con JS real y peticiones simuladas: **9/9** para alta/edición contextual de Estudiante/Admin/Comité, payload y token, ausencia de aprobación y errores JS. Sin peticiones a datos reales.
- Regresión Edge del CRUD común: **17/17** en repetición, escritorio/móvil, foco, modal, cancelación, CSRF inline, escape de nombres y respuestas tardías. La primera ejecución encontró timeout del modal en el arnés y no finalizó; se añadió registro por caso/limpieza de error al arnés y la repetición pasó sin modificar código de producción. La VF manual sigue siendo necesaria.
- Sintaxis de los dos PHP y dos JS modificados conforme; git diff --check conforme. Tras la renominación final de crearCatalogoOficial a crearNombreCatalogo, smoke adicional **3/3** con endpoints reales en BD sintética: alta contextual Admin, Comité y Estudiante. Total de comprobaciones funcionales satisfactorias: **80** (25+26+9+17+3), con la incidencia del primer arnés indicada arriba. Índice de Git vacío.
- Verificación READ ONLY de localhost: checksums de las **42 tablas sin cambios** respecto del comienzo del ensayo; dos columnas antiguas aún presentes, política Sin asignar activa y diez opciones normales legibles (siete internas, tres externas). Ninguna migración de esta Task se aplicó a origen; no se alteraron usuarios, credenciales, .env, .htaccess ni Ferozo.

Migración revisada SHA-256: **dbc617f91299d2ea20df0898e8d68034a17e4ddd28626acaba974a82ff168e45**.

## Dictamen y siguiente acción

**APROBADO PARA ACTIVACIÓN LOCAL; NO ES CIERRE FUNCIONAL NI APROBACIÓN DE PRODUCCIÓN.** El Review revisó los cuatro archivos de aplicación y la migración completos, referencias a métodos retirados y convivencia con la eliminación segura de catálogos. No hay aprobación automática de pendientes históricos. Si aparecen antes de activar, el preflight exige resolverlos primero.

Ejecución de esta nueva migración en localhost requiere autorización separada conforme al protocolo operativo del usuario: respaldo completo actualizado/verificado, mantenimiento, DDL revisado, comparación de todas las filas (en nombre_beca se comparan ID/nombre/tipo), validación de FK y opciones, y restablecimiento del acceso. El ALTER tiene commit implícito de MariaDB; no se ofrece rollback transaccional del DDL. Recuperación mediante respaldo. La autorización de la migración anterior no se extiende automáticamente a este archivo nuevo.

VF tras activar y recargar con Ctrl+F5, exclusivamente con datos nuevos de prueba:

1. VF-BS-1: Estudiante abre su ficha → Becas → Agregar. Selecciona tipo, marca Agregar un nombre de beca, completa nombre, institución y fechas y guarda. El antecedente y el nombre aparecen sin estado Pendiente. Admin/Comité comprueba que ese nombre aparece en Listas predefinidas del mismo tipo y en otra ficha autorizada. No usar fichas reales para esta prueba.
2. VF-BS-2: Admin o Comité edita ese nombre desde Listas predefinidas. La ficha refleja la corrección. Repite con el otro tipo de beca y verifica que Internas/Externas siguen separadas.
3. VF-BS-3: Admin o Comité elimina el nombre que está usado. La beca registrada conserva institución, fechas y propietario y muestra Sin asignar en el nombre. Sin asignar no se ofrece como opción al crear una beca nueva. Estudiante no obtiene controles de administración global.

Las VF anteriores de seguridad/listas/Sin asignar que no hayan sido confirmadas continúan pendientes. No hay autorización de staging, commit, push ni publicación en esta Task.

Ajuste del preflight durante la activación autorizada: un nombre ya APROBADO conservaba propuesto_por, sin referencias. Se elimina el bloqueo por proponente no nulo para nombres aprobados; ese metadato es precisamente una de las columnas que se retira y quedará en el respaldo. Pendientes/inactivos reales siguen bloqueando la migración. Se repite el ensayo aislado con un aprobado que conserva proponente antes de aplicar el archivo revisado. No se cambia el estado ni se borra el nombre para superar el control.
