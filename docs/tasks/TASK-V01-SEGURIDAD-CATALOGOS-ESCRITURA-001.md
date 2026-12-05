# TASK-V01-SEGURIDAD-CATALOGOS-ESCRITURA-001

Estado de cierre al 05/12/2026: **CERRADA FUNCIONALMENTE EN LOCALHOST**. El usuario confirmó «VF-UX-CIERRE: PASS» después del ajuste para subir al inicio tras eliminar. Esta confirmación completa las comprobaciones agrupadas VF-UX-EDITAR, VF-BECAS-UI y VF-AVISOS-LISTAS: foco/valor/cancelación al editar, formulario común de Becas, confirmación interna y retorno al inicio tras eliminación exitosa. Se conserva el PASS explícito previo de VF-CAT-ESC-1/2/3. Las menciones históricas a esas VF pendientes quedan superadas. Review técnico conforme. Staging, commit y push aún requieren autorización separada; este cierre no aprueba publicación integral de 0.1.

## Ajuste de cierre UX — 05/12/2026

El usuario indicó: «falta para cerrar que al eliminar cualquier lista tambien suba al inicio de la pagina». Se implementa en Listas predefinidas: después de una eliminación confirmada y exitosa, subir al inicio para dejar visible el resultado. Cobertura: Instituciones, Pueblos, cuatro tipos de Títulos, Financiamiento y Becas internas/externas. Cancelar o un rechazo/error no activa este desplazamiento.

Archivos de aplicación de este ajuste: js/funcAjax.js incorpora subirAlInicioLista y la invocación desde la eliminación de Pueblos/Títulos; admin/scripts/listas.js la invoca en las eliminaciones de Instituciones, Financiamiento y Becas. La función espera hidden.bs.modal si el modal de confirmación todavía está cerrándose y desplaza directamente si la respuesta llega después de su cierre; respeta prefers-reduced-motion. No se llama desde guardar o cancelar. Se mantienen los guards de respuesta tardía de Becas. Ambos scripts ya se versionan mediante filemtime. Sin cambios backend, migraciones o datos de origen.

Review dirigido de los cuatro caminos de éxito y del cierre del modal: **APROBADO PARA VF-UX-CIERRE**, pendiente de confirmación del usuario. node --check de ambos JS y git diff --check conformes. Regresión existente en Edge headless: 17/17, con scripts reales, datos sintéticos y AJAX simulado. La primera ejecución falló por consultar el estado del modal antes de su apertura; se corrigió el arnés para esperar visibilidad, sin modificar el modal de producción, y la repetición pasó. No se afirma que los 17 casos anteriores acrediten por sí solos el nuevo desplazamiento en las nueve categorías; su comprobación funcional se agrega a VF-UX-CIERRE. No se crean pruebas adicionales para este cambio visual acotado. Las nueve VF de seguridad/Becas/Sin asignar conservan su PASS.

Documentación de este ajuste: esta Task, REVIEW-CONSOLIDADO-CATALOGOS-2026-12-03.md y TASKS. Cinco archivos modificados por el incremento, todos pertenecientes al conjunto ya previsto. Sin staging, commit ni push.

## Validación funcional confirmada

El 02/12/2026, America/Santiago, el usuario confirmó expresamente «VF-CAT-ESC-1, VF-CAT-ESC-2 y VF-CAT-ESC-3: PASS». Queda aprobada la validación funcional de SEC-01/SEC-02: CRUD de Instituciones/Títulos/Pueblos por Admin, gestión por Comité y alta contextual de institución/título desde una ficha propia. Las indicaciones anteriores de VF-CAT-ESC pendientes quedan superadas. La revisión técnica y la evidencia aislada de controles de seguridad se conservan; el PASS manual no sustituye esas pruebas.

Este cierre corresponde a las tres VF indicadas. No acredita automáticamente VF-SA-1/2/3 de eliminación con referencias ni confirmaciones específicas de UX todavía no recibidas. Becas CRUD simple tiene su propio cierre VF-BS-1/2/3 PASS. Sin staging, commit, push ni aprobación de publicación.

Actualización 02/12/2026: la política de eliminación posterior, autorizada y migrada en localhost, está en TASK-V01-CATALOGOS-SIN-ASIGNAR-001 / ADR-004. Los casos de Becas que esperaban inactivación se sustituyen por eliminación con reasignación a Sin asignar y conservación de antecedentes. Las VF anteriores no se dan por PASS; no se repite SQL de migración desde esta Task. Sin staging/commit/push.

## Autorización y alcance

El usuario instruyó: «Vamos a comenzar con las tareas para resolver cada hallazgo y dejar todo funcional para publicacion». Primera unidad de trabajo de la revisión local de 0.1: SEC-01 (SQL de Instituciones) y SEC-02 (CSRF de escrituras de Instituciones, Títulos y Pueblos). Base 855277c, rama refactor/fase-0-seguridad.

Se parametrizan insertar/insertarObtenerId/editar de Institucion conservando las respuestas. Se extiende CrudCsrf y la configuración del footer compartido a las operaciones de escritura de los tres catálogos; guardias de rol y ownership continúan vigentes. Consultas públicas sin token y autoalta conservan sus contratos. Validación de tipo de nombre en las escrituras de Instituciones para evitar tratar arrays como cadenas.

Archivos de aplicación previstos: src/Model/Institucion.php, src/Security/CrudCsrf.php, ajax/institucion.php, ajax/titulo.php, ajax/pueblo.php y form-doc/footer.php. Documentación: esta Task y docs/TASKS.md. Ocho archivos del alcance. Se preservan los documentos de Reportes/diagnóstico preexistentes y ajenos a esta implementación.

Sin migraciones, nuevas funcionalidades, cambios de roles, texto institucional, conversiones de contraseña ni escritura en BD real desde herramientas. No se modifica el comportamiento histórico de las FK de Instituciones mediante esta Task. Staging, commit y push requieren las etapas separadas del protocolo.

## Criterios de aceptación y evidencia prevista

1. Apóstrofos, Unicode y entradas con sintaxis SQL permanecen como datos; INSERT crea una fila y UPDATE solo afecta el ID solicitado.
2. Las escrituras autenticadas exigen token de sesión vinculado al login; ausente, incorrecto, mal formado o de otro login se rechaza sin cambios.
3. Un token válido no concede un rol ni permite cambiar los antecedentes de otra persona. Anónimo continúa sin permisos de escritura.
4. Consultas públicas y forma de respuestas actuales se conservan. El footer emite la configuración para todos los consumidores y el prefilter sigue sin enviar el token a otro origen.
5. CRUD y guardias se prueban sobre endpoints/modelos reales con fixtures aislados; sintaxis, diff y consumidores se revisan antes del dictamen. No se sustituye la VF del usuario por esos resultados.

Estado: implementación completada; Review técnico aprobado y **VF-CAT-ESC-1/2/3: PASS confirmado por el usuario**. Validación funcional de SEC-01/SEC-02 completada. El estado de las demás VF se conserva según el apartado de cierre anterior. Sin staging, commit o push.

## Avisos de listas dentro de la página

Instrucción del usuario: «quitar el mensaje del navegador de local host para todas las listas». Se interpreta y aplica a la vista Listas predefinidas: no usar diálogos nativos al crear, editar o eliminar opciones, ni para el error CSRF de esa vista. Se mantiene confirmación de eliminación mediante el modal Bootstrap ya usado por las listas comunes; no se suprime el control de confirmación.

- listas.js: Guardar Becas no usa confirm; Eliminar usa confirmarEliminacion y envía catalog-inactivate únicamente desde su callback de confirmación. Se simplificó el helper a eliminarCatalogoBeca, sin dispatcher de acciones avanzadas.
- confirmDelete.js: detalle opcional mostrado mediante textContent, con el mismo texto predeterminado para consumidores anteriores. Becas explica la conservación de referencias. Los botones quedan deshabilitados hasta shown.bs.modal para impedir que un clic durante la animación ejecute una operación y deje el modal abierto; se mantienen callback once, Cancelar y limpieza tras hidden.
- crudCsrf.js: en la vista con el contenedor común de listas usa mostrarMensajeCRUD; los avisos de las demás pantallas conservan su comportamiento. Validación, token, alcance de URLs y origen no cambian.
- footer.php: filemtime para confirmDelete.js; crudCsrf.js y listas.js ya están versionados. No se agrega dependencia.

Se agregan dos archivos de aplicación al alcance revisado (js/components/confirmDelete.js y js/crudCsrf.js): **diez archivos de aplicación y dos de documentación, doce en total**. Los documentos anteriores de Reportes/diagnóstico se conservan aparte. Sin cambios de endpoints, permisos, SQL, esquema ni datos reales por este ajuste.

Review del diff de los cuatro archivos de aplicación afectados conforme. **17/17 comprobaciones actuales en Edge headless**: guardar/editar sin confirmación nativa, eliminar Becas con modal y referencias preservadas, Cancelar sin solicitud, confirmación dentro de página para Pueblos/cuatro tipos de títulos/Instituciones/Financiamiento, CSRF inline en los tres catálogos, formulario común, foco, tipos, cambio de lista y móvil. Todas las llamadas AJAX son simuladas y toda red está interceptada. window.confirm/window.alert fallan deliberadamente si se invocan durante el fixture y no se registran errores finales. **119/119** de prefilter/configuración repetidas por el cambio en crudCsrf.js; tres archivos JS pasan sintaxis, footer.php pasa PHP y git diff --check conforme. No se reejecutaron pruebas backend sin cambios que lo justificaran.

La primera ejecución reveló la carrera real entre un clic rápido y la animación del modal Bootstrap; se corrigió antes del dictamen. Se cerró el proceso aislado de prueba anterior y sus hijos; el fixture ya cierra su navegador también ante fallo. Los resultados finales reemplazan los 14 casos previos en becas-browser-results.json. No se atribuye una VF del usuario a estos resultados.

**REVIEW TÉCNICO — APROBADO PARA VF-AVISOS-LISTAS**, pendiente: Ctrl+F5 en Listas predefinidas; agregar y editar una Beca nueva sin popup de localhost; al eliminarla debe abrirse un modal dentro de la página. Cancelar debe conservarla y confirmar debe inactivarla. Verificar también que eliminar una opción nueva sin relaciones en otra lista usa el modal de la página. Los errores de la vista se muestran en el contenedor común. No probar borrado de instituciones reales asociadas. Los demás casos VF pendientes se mantienen; sin staging/commit/push.

## Decisión final de interfaz: Becas solo CRUD

El usuario corrigió el alcance: «debe quedar solo con un crud como las demas listas, sin las opciones». Esta decisión reemplaza la presentación con Más opciones descrita en las notas anteriores. Se retiraron de listas.js esa sección, los controles y llamadas de aprobar/cambiar tipo/unificar y sus helpers de opciones ya sin uso. Las filas conservan únicamente nombre, indicación del estado cuando corresponde, Editar y Eliminar. Alta, edición y Cancelar usan el campo común; tipo fijado por el menú interna/externa. Eliminar conserva catalog-inactivate y la confirmación de referencias, sin borrar antecedentes.

No se modificaron endpoints/modelos/BD ni se borraron operaciones internas del backend por un cambio de la vista. Las altas oficiales de Admin/Comité continúan APROBADAS por el contrato previo; los registros históricos PENDIENTE/INACTIVA no se aprueban ni reactivan silenciosamente. La retirada de aprobación de esta vista no define una aprobación automática de propuestas desde fichas; esa política permanece como límite a resolver en el cierre funcional si se incluye dicho flujo en la publicación.

Review dirigido del diff y consumidores conforme; no quedan controles ni referencias a catalog-approve/catalog-unify ni al selector de cambio de tipo en esta vista. **14/14 comprobaciones actualizadas en Edge headless** con scripts reales y AJAX simulado: mismo formulario, CREATE interno/externo, UPDATE con ID correcto, token, cancelar, foco/desplazamiento, inactivación con referencias, ausencia de acciones avanzadas en ambos tipos, cambio de lista, respuesta tardía, regreso a listas comunes y móvil. Cero errores del navegador. Los 17 casos documentados abajo corresponden al diseño intermedio y se sustituyen por estos 14 para la versión final. Sintaxis JS y diff conformes. Sin cambios de datos ni nuevas pruebas backend por esta eliminación de controles.

**REVIEW TÉCNICO — APROBADO PARA VF-BECAS-UI.** Recargar Ctrl+F5; verificar en ambas categorías que solo hay formulario común, Editar/Eliminar, agregar y editar un registro nuevo, Cancelar y desplazamiento. Eliminar solo el registro nuevo mediante la confirmación de inactivación. No aparecen Más opciones, Aprobar, Cambiar tipo o Unificar. La VF y las demás verificaciones de la Task siguen pendientes; no hay staging/commit/push.

## Estandarización de Becas autorizada durante VF

El usuario decidió: «no me parece necesaria la diferencia decido estandarizar ambas con el resto de las listas». Sustituye el editor separado de Becas descrito en la nota UX anterior. admin/scripts/listas.js usa ahora el mismo form_lista, dato_lista, oculto, Agregar/Editar/Cancelar y listas para Becas internas/externas y para los demás catálogos. No se crea un nuevo formulario por tipo. La categoría elegida fija tipo_beca en CREATE/UPDATE desde el formulario común.

Las filas usan el mismo patrón list-group-item, nombre y acciones Editar/Eliminar de las listas comunes. Eliminar ejecuta catalog-inactivate, con confirmación explícita de conservación de referencias; no hay DELETE físico nuevo. Las entradas inactivas siguen identificadas, como en el catálogo anterior. Más opciones conserva estado, proponente, referencias, aprobación de propuestas, cambio de tipo y unificación con destinos aprobados distintos del origen. El cambio de tipo se traslada del selector del formulario anterior a esa sección; no se elimina la operación. No se cambian las reglas backend.

Se reutiliza el mensaje común de CRUD. Cancelar, guardar o cambiar de categoría limpia la identidad en edición; Editar usa val(id) de manera coherente con ese reinicio. Se conserva el foco/desplazamiento al cuadro común. Las respuestas de listado/guardado de Becas comprueban que su categoría continúa seleccionada antes de alterar la vista, para evitar reemplazar otra lista al llegar tarde una respuesta. El token X-CSRF-Token de Becas se sigue leyendo del contenedor de metadata existente. CRUD principal y sus tokens permanecen separados.

### Review del ajuste

Se revisó el diff completo de listas.js contra HEAD y sus llamadas, el formulario de act.list.php, las operaciones catalog-* y sus contratos en ajax/beca.php y los helpers comunes. No quedan referencias activas en código de aplicación a beca_catalogo_form/nombre/tipo/lista, que pertenecían al editor retirado. Se conserva el alcance de diez archivos del incremento completo, ocho de aplicación y dos de documentación; este ajuste solo cambia listas.js más los dos documentos. La versión filemtime del script ya incorporada entrega la actualización.

No se modifican endpoints/modelos de Becas, permisos de Admin/Comité, ownership, SQL, transacciones, migraciones, registros reales ni programas académicos. El formulario compartido deriva las operaciones específicas de Becas al mismo servicio previo. Nombre, proponente, estado y opciones se construyen con .text/.val, sin interpolación HTML de datos. Los flujos de listas comunes conservan su dispatcher y cancelación; ya no pueden reutilizar accidentalmente el ID anterior después de cancelar.

Evidencia adicional: **17/17 comprobaciones en Edge headless**, con jQuery, Bootstrap y scripts reales, página de prueba aislada y todas las solicitudes interceptadas. Incluye un único formulario, carga por tipo, CREATE/UPDATE con ID y token correctos, desplazamiento/foco, cancelación, ausencia de HTML ejecutable, inactivación y referencias, aprobación, cambio de tipo, unificación válida/inválida, navegación entre categorías y respuesta tardía, regreso al editor común, vista móvil y cero errores del navegador. No son operaciones sobre la BD real ni la pantalla autenticada completa. Artefactos: test-becas-browser.cjs, becas-browser-results.json, becas-desktop.png y becas-mobile.png en la carpeta privada de esta Task. Capturas de escritorio/móvil inspeccionadas. Se corrigieron dos supuestos del fixture (dependencia cadenaMay de funcForm.js y capitalización del helper de etiquetas), sin atribuir esos errores a la aplicación. Node --check y git diff --check conformes; no se repitieron suites backend sin cambios que lo justificaran.

**DICTAMEN: REVIEW TÉCNICO — APROBADO PARA VF.** La aprobación técnica previa de SQL/CSRF se mantiene en su alcance; los resultados del nuevo flujo visual requieren confirmación del usuario. VF-UX-EDITAR se ejecuta ahora sobre el mismo campo para listas comunes y Becas. Caso adicional VF-BECAS-UI: con Ctrl+F5, alternar Becas internas/externas y una lista común; comprobar el mismo formulario, agregar/editar/cancelar una entrada nueva de prueba en cada tipo, desplazamiento al pulsar Editar y persistencia al recargar. Eliminar únicamente esa entrada mediante la confirmación de inactivación y comprobar la conservación de las relaciones según el comportamiento previo. Aprobar/unificar/cambiar tipo no deben probarse con registros reales asociados; se conservan y están cubiertos con datos simulados.

Retorno del ajuste: requiere una reversión autorizada de la interfaz de listas.js coherente con la versión de la Task, sin restauración de datos ni backend. Sin staging/commit/push. Permanecen pendientes los otros casos VF de la Task y los hallazgos de publicación ajenos a este ajuste.

## Ajuste UX autorizado durante VF

El usuario solicitó que al pulsar Editar en cualquier elemento de esta vista se navegue al cuadro de texto. Se aplica dentro de la Task activa a Listas predefinidas: admin/scripts/listas.js incorpora un helper común que enfoca sin scroll implícito y desplaza el campo por debajo de la cabecera fija, con margen; respeta la preferencia de movimiento reducido. Se invoca desde editarLista (Pueblos, títulos, Instituciones y Financiamiento) y editarCatalogoBeca (Becas internas/externas). admin/act.list.php versiona el script con filemtime para actualizar la caché.

Se agregan dos archivos de aplicación al alcance: total ocho de aplicación y dos de documentación, diez del incremento completo. Se conservan datos precargados, identidad en edición, botones Guardar/Cancelar, operaciones y tokens. No se modifican otros formularios de la aplicación por esta instrucción referida a la vista actual.

Review dirigido: dos rutas reales de entrada a Editar revisadas; desplazamiento usa posición actual del campo y límite inferior real del header fijo, no una altura fija. Node --check de listas.js, php -l de act.list.php y git diff --check conformes. Sin nuevos tests automatizados para este ajuste visual reversible ni afirmación de verificación en navegador. **REVIEW TÉCNICO — APROBADO PARA VF**, incluyendo VF-UX-EDITAR pendiente: en una lista larga, desplazarse a un elemento inferior y pulsar Editar; debe verse el campo con su valor y cursor, sin quedar cubierto por la cabecera. Repetir en una lista común y en Becas para cubrir ambos editores; Guardar/Cancelar siguen operando. Este caso se suma a VF-CAT-ESC-1/2/3 pendientes, sin dar ninguno por PASS.

## Review Técnico

Se examinó el diff completo de los seis archivos de aplicación contra 855277c y el documento nuevo de Task. Ocho archivos en este incremento: seis de aplicación y dos de documentación. docs/TASKS.md también contiene el trabajo documental anterior, que se conserva; no se atribuye todo su diff a esta corrección. Permanecen cuatro documentos no rastreados anteriores de Reportes/preparación/revisión, fuera de esta implementación. El índice Git está vacío.

| Archivo | Resultado |
|---|---|
| src/Model/Institucion.php | INSERT/UPDATE con placeholders y parámetros. insertar conserva el resultado de ejecutarEscritura; insertarObtenerId devuelve el mismo ID string del helper; editar limita el ID numérico. No se cambian resolverId, lectura, DELETE ni las FK. |
| src/Security/CrudCsrf.php | Solo tres entradas adicionales en WRITES. Se conserva validación de formato, sesión/login, método y comparación constante. No se modifica el comportamiento de Admin/Docente/Estudiante ni los tokens de autoalta. |
| ajax/institucion.php | Enforce antes de la escritura y rechazo controlado del nombre que no sea string; guardias global/contextual conservadas. No cambia el contexto permitido ni el usuario objetivo. |
| ajax/titulo.php | Enforce antes del procesamiento; permiso global, usuario propio e id_grado propio conservados. |
| ajax/pueblo.php | Apertura de sesión previa al enforce; guardias Admin/Comité y protección de dependencias conservadas. READ público continúa disponible. |
| form-doc/footer.php | Lista de seis endpoints, incluido el CRUD principal anterior. Token/JSON seguro y orden de carga existentes conservados; no se modifica el JavaScript ni se agregan listeners por formulario. |
| Esta Task y docs/TASKS.md | Autorización, alcance, trazabilidad, pruebas, dictamen y VF pendiente. |

### Autorización, ownership y contratos

Las lecturas de los tres catálogos siguen siendo públicas, sin exigir un token. El prefilter puede adjuntarlo a POST read de una sesión autenticada, pero el backend no lo exige para leer. El token es una condición adicional de escritura y no concede un rol. Las escrituras anónimas siguen rechazadas por sus guards; las autenticadas con token ausente/incorrecto se rechazan antes de consultar o modificar tablas del endpoint.

Instituciones/Títulos: Admin/Comité conservan gestión global; Docente/Estudiante conservan insert contextual con su propio usuario. Títulos comprueba además ownership del grado cuando se especifica. Pueblos conserva escritura exclusiva Admin/Comité. Las respuestas de éxito continúan como string JSON/ID string JSON, los listados conservan campos nominales y el DELETE conserva su objeto de resultado. El error de token mantiene el contrato común CSRF_INVALIDO y el aviso global sin reintento automático.

Se examinaron consumidores en admin/scripts/listas.js, js/funcAjax.js, form-doc/scripts/usuario.js, grado.js, beca.js, postdoctorado.js, pasantia.js, proyecto.js, tesis.js y editores personales. Usan jQuery $.ajax/$.post y reciben el prefilter cargado antes de esos scripts. La pantalla administrativa admin/act.list.php incluye el footer compartido. No hay nuevo contrato por formulario ni tokens expuestos a otro origen. El comportamiento con rutas localhost fijadas en otros scripts se mantiene como pendiente de preparación del destino; para VF local usar el origen localhost configurado.

### SQL, datos y retorno

No hay migración ni conversión de credenciales. INSERT y UPDATE afectados siguen siendo sentencias individuales con el mismo helper, sin añadir commits que rompan transacciones del consumidor. El DELETE conserva su transacción y manejo de dependencias existente. Las pruebas del modelo y de endpoints utilizan conexión sustituida por SQLite en memoria antes del autoload; no conectan con MySQL. Solo se adapta FOR UPDATE en el dialecto del fixture. Sesiones sintéticas montadas después del bootstrap aíslan las guardias del endpoint; no acreditan el ciclo completo de autenticación e inactivación, ya cubierto por otros incrementos.

Retorno técnico, si fuera necesario: restablecer conjuntamente los seis archivos de aplicación a la base anterior mediante una operación autorizada y revisar los consumidores; no requiere restaurar esquema ni datos de esta implementación. Esa reversión reintroduciría los hallazgos y no aprobaría publicación. No se ejecutó reversión.

### Evidencia ejecutada

Artefactos privados: C:/Users/volca/.codex/visualizations/2026/11/13/01a1d73e-4d1d-7201-8602-25624da60c81/v01-catalogos-escritura/.

- Python test-backend.py: **174/174**. Endpoints/modelo reales en SQLite en memoria: CRUD por Admin/Comité, anónimo, Docente/Estudiante propios/ajenos, grado ajeno, dependencia/no encontrado, consultas públicas, tokens ausentes/incorrectos/malformados/de otro login, método incorrecto, nombres con apóstrofo/Unicode/sintaxis SQL y tipo inválido. Snapshots de las cinco tablas sintéticas prueban ausencia de cambios ante rechazo; no quedan transacciones abiertas. backend-results.json contiene resultados.
- Node test-frontend.cjs: **119/119**. Extrae la lista real de endpoints del footer y ejecuta el prefilter real en Node VM: URL relativa/absoluta, datos objeto/serializados, seis endpoints, métodos, errores y ausencia de envío a origen/puerto/ruta ajenos. No se afirma prueba de DOM/navegador real. frontend-results.json contiene resultados.
- Python check-native.py: **6/6** sintaxis PHP de archivos afectados y **3/3** consultas públicas contra Apache real. Sin escrituras HTTP ni cuerpos de datos reales guardados. native-results.json incluye hashes SHA-256 de los archivos de aplicación probados.
- git diff --check: conforme. Se revisó git diff completo y git diff --cached --stat: sin staging. Sin commit/push.

### Riesgos y pendientes

- La VF del usuario debe confirmar los formularios reales y creación contextual después de recargar; una pestaña abierta antes del cambio tiene la lista anterior de endpoints y debe recargarse con Ctrl+F5.
- No se probó CRUD de escritura sobre la BD real desde herramientas. Las pruebas aisladas no sustituyen la VF ni certifican todos los motores/condiciones de producción.
- La eliminación histórica de Instituciones puede activar FK CASCADE. No se cambió esa política; en VF eliminar solo registros nuevos sin relaciones. No usar registros reales asociados para probar borrado. La política de dependencias debe revisarse en el cierre general antes de aprobar la publicación.
- La protección de salida de todos los renderizadores académicos no se certifica por esta Task; los renderizadores propios de grado.js quedan para revisión dirigida del cierre. Parametrizar SQL no sustituye escapar la salida HTML.
- Las 23 credenciales heredadas, las cuatro rutas antiguas y los cierres funcionales pendientes siguen abiertos; esta aprobación de VF no es aprobación de publicación de 0.1.

**DICTAMEN: REVIEW TÉCNICO — APROBADO PARA VF-CAT-ESC-1/2/3.** SEC-01/SEC-02 corregidos técnicamente en el alcance descrito; aceptación funcional pendiente.

## Instrucciones de VF

Preparación: usar http://localhost/antropologiaIntranet/ y recargar con Ctrl+F5 después de iniciar sesión. Usar exclusivamente datos nuevos de prueba. Para listas, abrir como Admin http://localhost/antropologiaIntranet/admin/act.list.php (Listas predefinidas). No hacen falta consola, SQL ni edición de tokens; los rechazos técnicos están cubiertos por la suite aislada.

### VF-CAT-ESC-1 — Catálogos desde Admin

1. Seleccionar Instituciones. Agregar `VF01 Instituto O'Brien`, editarlo a `VF01 Instituto O'Brien actualizado`, recargar la lista y comprobar que existe una sola fila con el nombre correcto.
2. Eliminar únicamente esa institución recién creada, sin haberla asociado a ninguna ficha. Confirmar que desaparece de la lista.
3. Repetir agregar → editar → eliminar con `VF01 Pueblo prueba` en Pueblos Indígenas y `VF01 Título prueba` en Doctorado. No tocar opciones existentes.

Esperado: operaciones completadas sin errores de SQL/seguridad; la consulta y los cambios permanecen después de recargar. Si aparece una solicitud de recarga, hacerlo una vez; si vuelve en la página recién cargada, informar fallo.

### VF-CAT-ESC-2 — Gestión desde Comité

1. Cerrar sesión de Admin e ingresar como Comité. Abrir Listas predefinidas y recargar con Ctrl+F5.
2. Agregar `VF01 Comité institución`, editar su nombre y confirmar la persistencia al recargar. Eliminar solo ese registro nuevo y sin relaciones.

Esperado: Comité conserva las operaciones aprobadas; el nuevo token de su sesión permite guardar sin usar una sesión anterior.

### VF-CAT-ESC-3 — Alta contextual desde una ficha propia de prueba

1. Ingresar con Docente o Estudiante de prueba. Abrir su propia ficha académica → Grado académico → agregar.
2. Completar los campos obligatorios y seleccionar Otro/Otra institución para crear `VF01 Contextual O'Brien`; seleccionar Otro en el título y usar `VF01 Título contextual`.
3. Guardar y volver a consultar el antecedente. Confirmar que se muestran la institución/título elegidos y que no aparece error de seguridad ni duplicado por reintento.

Esperado: crear opciones desde la ficha propia sigue funcionando. No eliminar la institución/título del catálogo mientras esté asociado al antecedente de prueba.

Confirmación requerida: VF-CAT-ESC-1, VF-CAT-ESC-2 y VF-CAT-ESC-3: PASS, o indicar el caso y el comportamiento observado. No se inicia staging/commit ni la siguiente implementación a partir de las pruebas automatizadas.
