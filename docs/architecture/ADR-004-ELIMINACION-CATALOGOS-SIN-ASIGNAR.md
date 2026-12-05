# ADR-004 — Eliminación de catálogos con reemplazo técnico Sin asignar

Actualización del acuerdo sobre Becas (02/12/2026): TASK-V01-BECAS-CRUD-SIMPLE-001 retira el circuito de propuestas/aprobación y elimina estado_catalogo/propuesto_por. Los actores autorizados a sus formularios pueden aportar nombres; Admin/Comité conservan el CRUD global. La política Sin asignar de este ADR continúa vigente. La nueva migración fue autorizada y aplicada en localhost (preflight 10/10, postflight 25/25); el usuario confirmó VF-BS-1/2/3 PASS y la Task quedó cerrada funcionalmente. No se aprueban pendientes/inactivos históricos automáticamente. Véase ../tasks/TASK-V01-BECAS-CRUD-SIMPLE-001.md para evidencia, Review y VF.

## Estado y autoridad

**ACEPTADO Y VALIDADO FUNCIONALMENTE POR EL USUARIO EN LOCALHOST — VF-SA-1/2/3 PASS.** Fecha: 02/12/2026, America/Santiago. Tras revisar el efecto de CASCADE sobre Grados, el usuario instruyó «aplicar esta correccion los elemento de la lista se deben poder borrar pero no afectar otras tablas que las referencien, sin asignar». Posteriormente autorizó expresamente ejecutar la migración en localhost. Se aplicó con respaldo actualizado, mantenimiento temporal y 30/30 verificaciones posteriores conformes: filas originales conservadas, nueve reemplazos ocultos, doce FK RESTRICT y ninguna reasignación automática al activar. El usuario confirmó las tres VF de conservación de antecedentes, edición y protección estructural. Ferozo no se modificó. La Task de aplicación es TASK-V01-CATALOGOS-SIN-ASIGNAR-001; las autorizaciones Git permanecen separadas.

El usuario confirmó además proteger Pueblos ID 1, registro estructural utilizado por No pertenece. Se conserva como dato válido existente; no es uno de los reemplazos Sin asignar ni puede editarse/eliminarse desde el CRUD.

## Concreción técnica revisada

Se implementa el registro estable de IDs en catalogo_sistema (catálogo/tipo/ID), sin agregar flags a cada tabla existente ni asumir que una etiqueta identifica por sí sola un registro técnico. Hay nueve filas técnicas: Instituciones, Pueblos y Financiamiento, cuatro tipos de Títulos y dos de Becas. catalogo_politica controla activación y catalogo_eliminacion registra origen, destino, actor, fecha y claves de cada referencia afectada. Las tablas técnicas son InnoDB, sin acceso HTTP ni endpoints de consulta de auditoría. El JSON del footer solo contiene catálogo/tipo/ID técnico, no datos personales.

Para conservar los contratos actuales de los editores, una referencia técnica ya presente puede enviarse como metadata de la edición y se conserva solo si el backend verifica que es el valor actual de la misma fila/campo. Se rechaza en CREATE y si intenta trasladarse a otra fila. No se agrega una option con ese ID: el select conserva su placeholder y una leyenda exterior muestra Sin asignar; un helper acotado a trece selectores mantiene la serialización existente y restaura validación requerida al elegir una opción real. Tesis adapta explícitamente sus dos campos de institución al usar FormData nativo. Esta concreción sustituye la alternativa de omitir campos propuesta en el punto 3, sin permitir elegir Sin asignar en formularios ni usarlo como valor inicial.

Las nueve FK antes CASCADE pasan a RESTRICT; las otras tres de catálogos editables ya tenían RESTRICT y se conservan. Las cinco FK de Países no cambian. La eliminación de Nombres de Becas pasa a eliminación física con reasignación y traza. La implementación inicial admitía catalog-inactivate como alias de transporte; la posterior TASK-V01-BECAS-CRUD-SIMPLE-001 retiró ese alias junto con aprobación/unificación, dejando catalog-delete como operación vigente. El circuito de propuestas se retiró mediante esa Task separada, sin aprobar pendientes históricos automáticamente.

Validaciones, límites y activación: [Task de aplicación](../tasks/TASK-V01-CATALOGOS-SIN-ASIGNAR-001.md). Las secciones siguientes conservan el razonamiento de la propuesta inicial; ante alternativas físicas o contractuales, prevalece esta concreción aceptada y revisada.

La Task de seguridad/UX de catálogos permanece implementada con sus VF pendientes. Este ADR no la declara cerrada ni transforma sus pruebas anteriores en validación de la política nueva. ADR-003 conserva su estado propuesto y su alcance independiente.

## Evidencia del estado actual

Lectura de information_schema en transacción READ ONLY, sin datos personales: 17 FK hacia los seis catálogos analizados; 15 columnas NOT NULL y dos nullable. Artefacto privado catalog-fks.json en v01-catalogos-escritura/.

| Catálogo | Referencias FK actuales | ON DELETE |
|---|---|---|
| Instituciones | Beca, Cotutela, Grado, Pasantía, Postdoctorado, Proyecto, Tesis y Usuario: ocho columnas | CASCADE |
| Nombres de Becas | Beca.nom_beca | CASCADE; la interfaz vigente inactiva el nombre en vez de borrarlo |
| Pueblos | Usuario.pueblo | RESTRICT; columna nullable |
| Títulos | Grado.tit_grado | RESTRICT |
| Financiamiento | Proyecto.fuente_financiamiento | RESTRICT |
| Países | Cotutela, Pasantía, Tesis y dos columnas de Usuario | RESTRICT; catálogo actualmente de consulta, sin CRUD habilitado |

Eliminar físicamente Instituciones desde su modelo actual puede borrar filas relacionadas y sus dependencias. No debe utilizarse ese comportamiento como sustituto de la política propuesta. El listado de FK es un inventario inicial: antes de implementar se deben verificar relaciones lógicas sin FK, triggers, constraints, dependencias adicionales y diferencias del servidor destino.

## Decisión propuesta

### 1. Alcance funcional

La política se aplica a catálogos editables desde Listas predefinidas y a sus referencias; no a personas, perfiles, roles, antecedentes académicos completos o cualquier tabla de negocio por el mero hecho de tener una FK. No habilita CRUD de Países ni eliminación de estados del sistema.

- Con referencias: Eliminar sustituye exclusivamente esas FK por el reemplazo técnico correspondiente; conserva las filas de negocio y sus otros campos/relaciones y retira el elemento original del catálogo.
- Sin referencias: Eliminar retira el elemento sin alterar otras filas ni generar asignaciones artificiales.
- El resultado de consulta de una referencia reemplazada se muestra como Sin asignar. No se afirma que originalmente faltaba el dato ni se usa ese valor como cero para reportes.
- Crear o editar normalmente nunca asigna el reemplazo técnico por defecto. Los campos requeridos siguen siendo requeridos.

### 2. Representación del reemplazo

Usar filas técnicas reservadas en los catálogos correspondientes. No utilizar ID 0 ni un único ID universal. El ID lo genera la BD y el sistema lo resuelve por una marca técnica estable, no por el texto visible.

Una posible implementación física a evaluar en la Task es una clave de sistema nullable y única en cada catálogo: filas normales sin clave; filas reservadas identificadas por dominio/tipo. No se fija DDL ni se presume que la etiqueta por sí sola diferencia un registro técnico de uno creado por un usuario.

Títulos necesita reemplazos por tipo de grado; Becas necesita reemplazos interna/externa coherentes con tipo_beca. Cada uno puede mostrar la misma etiqueta Sin asignar, pero no debe cruzar dominios ni romper las validaciones actuales. Instituciones/Pueblos/Financiamiento requieren su propio reemplazo. Los registros técnicos no pueden editarse, eliminarse, unificarse, aprobarse ni usarse como destino ordinario, incluso por Admin. No deben contaminar conteos de entidades reales.

No se propone NULL generalizado: 15 columnas inventariadas no lo admiten y los INNER JOIN actuales podrían ocultar fichas/antecedentes sin ajustes transversales. Tampoco se propone ON DELETE SET DEFAULT: no proporciona esta política en InnoDB/MariaDB; se requiere una operación de aplicación explícita. Fuente primaria: [Foreign Keys, MariaDB](https://mariadb.com/docs/server/ha-and-performance/optimization-and-tuning/optimization-and-indexes/foreign-keys).

### 3. Formularios y contratos

- Los endpoints de opciones filtran todos los registros técnicos, tanto los selectores globales como los contextuales y las búsquedas.
- CREATE rechaza la asignación explícita de un ID técnico, aunque se envíe por una solicitud manipulada. La exclusión visual no es un control suficiente.
- En edición de una ficha ya afectada se muestra el valor actual Sin asignar como información fuera del selector. El selector permite elegir solo un valor real; no debe introducirse una option seleccionable o escondida con el ID reservado.
- Editar otro campo debe poder conservar la referencia técnica existente, sin forzar correcciones ajenas. Para ello la implementación debe definir preservación explícita cuando esa referencia no se cambia: comprobar el valor actual en backend, no aceptar un ID técnico aportado por el cliente ni convertir un vacío nuevo en Sin asignar. Las actuales formas de payload se deben adaptar por consumidor, sin autorizar omisiones genéricas de campos obligatorios.
- Si se elige una nueva opción real, se reemplaza la referencia técnica y se aplican las validaciones habituales de tipo/rol/ownership.
- Exportaciones y futuras estadísticas no deben contar Sin asignar como institución, título o beca real. Reportes sigue pausado; no se desarrolla por este ADR.

### 4. Operación y seguridad

La confirmación dentro de la página informa cuántos registros se afectan, que sus datos se conservan y que la asignación original será retirada. La ejecución requiere sesión, permiso de gestión actual y CSRF. No se amplían autoridades de Docente/Estudiante por permitir crear opciones contextuales.

Operación DML atómica: iniciar transacción; bloquear el catálogo original y validar que no sea técnico; resolver/bloquear el reemplazo por dominio/tipo; actualizar todas las FK autorizadas que apuntan al original; registrar la sustitución; eliminar el original solo cuando no quede ninguna referencia; comprobar filas afectadas y confirmar. Ante cualquier error se revierte todo. Deben probarse altas concurrentes que pretendan seguir usando el ID retirado y orden determinista de bloqueos.

Las FK hacia catálogos editables deben pasar a RESTRICT como barrera de seguridad frente a DELETE directo; ninguna puede destruir antecedentes por CASCADE. Reasignar referencias será responsabilidad explícita de la operación, no un efecto implícito de la FK. No deshabilitar FOREIGN_KEY_CHECKS. La actualización de constraints y la creación de filas técnicas requieren migración revisada y respaldo; no se consideran parte atómica de la transacción DML, dado el comportamiento de DDL de MariaDB.

Lista explícita de tablas/columnas permitidas en la implementación; no construir SQL con nombres recibidos desde formularios ni recorrer y reasignar cualquier FK arbitraria sin revisión. No modificar fechas, estado académico, guía, autoría, permisos o datos personales ajenos al campo de catálogo afectado.

### 5. Historia y reversibilidad

Sustituir una FK cambia el significado actual del dato: una tesis que apuntaba a Universidad X pasará a mostrar Sin asignar. No equivale a una simple ocultación de la opción ni conserva la relación histórica original en el registro principal. Este efecto necesita aceptación explícita antes de aplicar la política.

Se propone registrar técnicamente cada eliminación/reasignación, con catálogo y fila originales, etiqueta/tipo original, actor, fecha, destino técnico y referencias concretas afectadas. El registro debe persistir en la misma transacción y quedar protegido, fuera de resultados de opciones y acceso público; no supone una nueva pantalla de auditoría para 0.1. El diseño físico y permisos de ese registro se resolverán en la Task de implementación. Un log de conteos no basta para reconstruir qué registros apuntaban a cada catálogo cuando varias eliminaciones terminan en el mismo Sin asignar.

Además se requiere respaldo privado previo a migración/datos y ensayo de restauración. No prometer un botón Deshacer: restaurar debe evitar sobrescribir correcciones legítimas posteriores y requiere una operación técnica autorizada. No eliminar catálogos históricos usados por varias personas sin informar el alcance.

### 6. Coherencia con Becas

La interfaz de Becas fue reducida a CRUD, pero su modelo todavía conserva estados y propuestas. Aplicar este ADR a Nombres de Becas debe reemplazar su inactivación actual por la misma política aprobada o documentar una excepción explícita; no presentar comportamientos diferentes como una regla universal.

Resolver antes de esa implementación: compatibilidad del reemplazo por tipo con visibilidad de opciones y validaciones de Beca, preservación de referencias históricas y tratamiento de propuestas pendientes al no existir botón Aprobar. Este ADR no convierte propuestas en aprobadas silenciosamente ni crea módulos nuevos. Si ese ajuste funcional se acuerda, debe quedar en el alcance concreto de la Task.

## Alternativa considerada y efecto de la decisión

Conservar cada catálogo referenciado inactivo y mantener su FK original permitiría retirar la opción y conservar íntegra su asignación histórica; no cumpliría el reemplazo literal por Sin asignar en el registro principal. Se deja como alternativa para el cliente si prioriza historia académica exacta. La propuesta aquí documentada sigue la reasignación solicitada y exige trazabilidad para no perder el origen irreversiblemente.

## Validación y siguiente paso

Requisitos de prueba para la futura implementación: delete sin referencias, con referencias en cada columna afectada, múltiples referencias, tipos, fila técnica protegida, opciones sin técnico, ID técnico manipulado, edición de otro campo preservando valor actual, nueva asignación real, cero pérdida de filas de negocio, rollback inducido, doble eliminación y concurrencia. READ/joins deben seguir mostrando todas las fichas; clasificar Sin asignar como dato faltante, no entidad real. Verificar backup y retorno antes de autorizar migración.

**REVIEW DEL DISEÑO — PROPUESTO, no implementado.** El requisito visual/funcional está descrito, existe evidencia de FK y se identifica el cambio semántico pendiente de aprobación. No hay dictamen APROBADO PARA VF de esta política nueva. Próximo paso tras aprobación: análisis de impacto por consumidor y Task/migración concreta para los catálogos que se acuerden; protocolo de Review Técnico y VF antes de Git/publicación.
