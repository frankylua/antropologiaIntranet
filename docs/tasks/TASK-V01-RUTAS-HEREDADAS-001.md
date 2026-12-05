# TASK-V01-RUTAS-HEREDADAS-001

Estado: **CERRADA FUNCIONALMENTE EN LOCALHOST — VF-RUTAS-CIERRE: PASS**. Review técnico aprobado y validación agrupada confirmada expresamente por el usuario el 05/12/2026, America/Santiago. Sin staging, commit ni push.

## Cierre funcional confirmado

El usuario confirmó «VF-RUTAS-CIERRE: PASS». Se acepta la navegación desde Olvidé mi contraseña al formulario vigente y desde el menú autenticado a Mi perfil y Reglamento. Este cierre no acredita descargas de documentos de Reglamento ni convierte SEC-03 u otros módulos pendientes en PASS. Las instrucciones de VF pendiente que se conservan abajo son antecedentes y quedan superadas para esta comprobación.

Conjunto concreto preparado para solicitar staging y commit: rec.pass.php, perfil.php, ed.dat.pers.php, reglamento.php, docs/tasks/TASK-V01-RUTAS-HEREDADAS-001.md y docs/TASKS.md (seis archivos). Título propuesto: «Retira rutas heredadas que exponían errores PHP». Se preservan fuera los cuatro documentos de análisis/preparación previos. La confirmación funcional no autoriza operaciones Git ni publicación; ejecución de staging/commit pendiente de autorización expresa del usuario.

## Alcance autorizado y hallazgo

Continúa la instrucción de resolver los hallazgos de cierre de la versión 0.1, tras el push del conjunto de catálogos confirmado por el usuario. Atiende SEC-04 de REVISION-LOCAL-V0.1-SEGURIDAD-2026-12-02.md. Base de este incremento: 5729e77. Reportes sigue pausado y la decisión de publicación integral permanece separada.

Antes del cambio, GET de rec.pass.php, perfil.php, ed.dat.pers.php y reglamento.php de la raíz devolvía HTTP 200 con errores PHP por functions.php ausente. Son wrappers de vistas antiguas. La recuperación vigente está en form-doc/rec.pass.php; el header dirige a fichas actuales y Reglamento en form-doc/. El botón btn_perfil existe en admin/inicio.php y su URL relativa perfil.php resuelve admin/perfil.php: no apunta al wrapper raíz.

Se sigue la política de rutas retiradas existente en ed.pass.php e ingr.curso.php: HTTP 410 con mensaje controlado. No se agregan redirecciones que interpreten parámetros antiguos ni se duplican pantallas actuales.

## Trazabilidad y Review técnico

Seis archivos de este incremento: cuatro PHP y dos documentos. Se preservan los cuatro documentos de análisis/preparación que ya estaban fuera del commit anterior.

| Archivo | Cambio revisado |
|---|---|
| rec.pass.php | Retira include inexistente y wrapper antiguo; 410 con indicación de abrir Olvidé mi contraseña desde el login. |
| perfil.php | Retira include inexistente y wrapper antiguo; 410 con indicación de abrir Mi perfil desde el menú. |
| ed.dat.pers.php | Retira include inexistente y wrapper antiguo; 410 con indicación de editar desde la ficha autorizada. |
| reglamento.php | Retira include inexistente y wrapper antiguo; 410 con indicación de usar el Reglamento del menú. |
| Esta Task | Autorización, evidencia, alcance, Review y VF agrupada. |
| docs/TASKS.md | Estado del hallazgo SEC-04 y siguiente cierre manual. |

Los cuatro wrappers comparten respuesta text/plain UTF-8, Cache-Control: no-store y X-Content-Type-Options: nosniff. No cargan sesión, configuración, modelos ni vistas; tampoco procesan parámetros o cuerpos POST. No exponen mensajes de excepción, rutas locales, datos o credenciales. Se revisaron los cuatro archivos completos y los consumidores activos del menú/botón. No se cambia la autenticación ni los guards de los destinos actuales.

Sin cambios en .htaccess, .env, migraciones, contraseñas, BD de negocio ni Ferozo. La retirada de los wrappers no resuelve el contenido o descarga pendiente del módulo Reglamento; no se declara una descarga funcional por este cambio. Tampoco resuelve SEC-03 de credenciales heredadas ni los cierres de otros módulos.

## Evidencia ejecutada

**24/24 comprobaciones conformes**. Evidencia privada: v01-rutas-heredadas/http-results.json en el directorio de visualizaciones del proyecto.

- Cuatro PHP sin errores de sintaxis.
- Doce comprobaciones sobre Apache local: GET/HEAD/POST para los cuatro wrappers. HTTP 410, Content-Type/control de caché/nosniff correctos, sin errores PHP ni trazas de rutas locales; HEAD sin cuerpo. POST usa datos sintéticos y no ejecuta escrituras de negocio.
- Seis comprobaciones de rutas actuales sin sesión autenticada: login y recuperación responden 200; recuperación contiene los dos formularios vigentes; perfil Admin, Reglamento y fichas Docente/Estudiante redirigen al acceso según sus guards. No se usaron cookies de usuarios ni se enviaron correos.
- Dos comprobaciones de regresión: ed.pass.php e ingr.curso.php mantienen HTTP 410.

git diff --check conforme. No se repiten suites de catálogos, password reset o CRUD que no cambiaron. La prueba manual se limita a navegación autenticada, que la comprobación HTTP anónima no acredita.

## Dictamen y VF agrupada

**APROBADO PARA VF-RUTAS-CIERRE.** Se elimina la exposición de errores de SEC-04 y se conservan las rutas actuales con sus permisos. No equivale a aprobación de publicación ni a autorización Git.

Una comprobación manual:

1. Desde el login vigente, pulsar Olvidé mi contraseña y comprobar que abre el formulario actual; volver al login. No es necesario enviar un correo ni cambiar una contraseña.
2. Ingresar como Admin o Comité; abrir Mi perfil y Reglamento desde el menú. Deben abrir sus vistas actuales sin errores PHP. Solo se verifica navegación, no la descarga pendiente de documentos de Reglamento.

Confirmar «VF-RUTAS-CIERRE: PASS» o indicar qué enlace falla. No se exige volver a probar manualmente los doce casos HTTP de wrappers ya automatizados.

Retorno técnico, si fuese necesario: restaurar únicamente los cuatro wrappers mediante una acción autorizada. No se necesita restaurar datos ni esquema; hacerlo reintroduciría el hallazgo y no aprobaría publicación. No se ejecutó reversión.
