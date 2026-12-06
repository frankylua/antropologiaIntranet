# TASK-V01-REGLAMENTO-DOCUMENTOS-001

Estado: **CERRADA FUNCIONALMENTE EN LOCALHOST — VF-REGLAMENTO-1 Y VF-REGLAMENTO-2: PASS**. Confirmación expresa del usuario el 06/12/2026, America/Santiago. Review técnico conforme. Sin staging, commit, push ni despliegue.

## Cierre funcional confirmado

El usuario confirmó «VF-REGLAMENTO-1 y VF-REGLAMENTO-2: PASS». Se aceptan carga de título/PDF por Admin y Comité, lista persistente creciente, descarga por título y consulta sin carga por Estudiantes habilitados y Docentes activos aceptados o no. Las referencias siguientes a VF pendiente son antecedentes superados por esta confirmación. La migración ya está aplicada en localhost: no repetirla para cerrar Git.

Conjunto concreto preparado para solicitar staging y commit: form-doc/reglamento.php, form-doc/scripts/reglamento.js, ajax/reglamento.php, src/Model/Reglamento.php, migrations/TASK-V01-REGLAMENTO-DOCUMENTOS-001.sql, form-doc/header.php, esta Task, docs/governance/REGISTRO-ALCANCE-V01-REGLAMENTO-001.md y docs/TASKS.md (nueve archivos). Título propuesto: «Agrega carga y descarga de reglamentos PDF con acceso por roles». Cuatro documentos previos y evidencias/respaldo privados fuera del conjunto. Este cierre no autoriza staging, commit, push ni publicación. Se conservan como evidencia 64 comprobaciones iniciales, 91 de activación y 20 del ajuste Docente; no se afirma una nueva ejecución integral de esos ensayos.

## Ajuste autorizado de consulta Docente

El usuario precisó: «como profesor aceptado o no en el doctorado debo poder ver el reglamento en el menu de la lista y su interfaz descargable». Se amplía expresamente la lectura a Docentes activos en estados 1 (Pendiente), 2 (Aceptado) y 3 (Rechazado). Se conserva AcademicSession antes de los gates: el estado 4 Inactivo no recupera acceso Docente y otros roles válidos conservan su acceso.

Se alinean el enlace de form-doc/header.php, la vista y el endpoint de Reglamento. No se exige Aceptado ni capability reglamento.ver al rol Docente activo. Carga exclusiva de Admin/Comité. No cambian login, Authorization, AcademicSession ni reglas de Cursos/Calendario. Esta instrucción supera la limitación inicial de mantener solo lectores anteriores y la condición histórica del menú. Sin nueva migración.

Alcance final: nueve archivos, los ocho enumerados más form-doc/header.php. Validación adicional 20/20 en HTTP y páginas PHP, con profesores ficticios 1/2/3 sin rol Aceptado ni capability; lectura, PDF idéntico, carga rechazada, menú y vista sin Agregar. Estado 4 bloqueado aunque presente sesión Docente anterior; estado 4 con Admin conserva acceso administrativo. Sin nuevas filas por escrituras denegadas. Tres PHP y diff conformes. Review del ajuste: APROBADO PARA VF. Se conservan las 64 comprobaciones iniciales y 91 de activación como evidencia de sus etapas, sin afirmar repetición integral de ellas.

## Activación local autorizada

El usuario confirmó «Autorizo ejecutar la migración de Reglamento en localhost». Preflight confirmó la base local c1441353_antr_db, 42 tablas, reglamento vacía y esquema esperado. Límites locales: upload_max_filesize y post_max_size de 40M; max_allowed_packet de 16 MiB, suficientes para el límite de aplicación de 5 MiB.

Antes de DDL se generó respaldo privado completo con mysqldump, verificando código de salida, presencia de las 42 tablas, tamaño, SHA-256 y datos de origen sin cambios durante el respaldo. No se afirma ensayo de restauración de este respaldo. Archivo y reporte quedan en v01-reglamento fuera de webroot/Git; el archivo temporal de credenciales se retiró al terminar.

Aplicación: únicamente ALTER TABLE de migrations/TASK-V01-REGLAMENTO-DOCUMENTOS-001.sql. Postflight 91/91 conforme: datos y recuentos de las 42 tablas conservados, esquemas de las otras 41 sin cambios, inventario igual, PK de Reglamento conservada, nuevas columnas y charset, arch_regl opcional, FK RESTRICT, documento único y consulta de listado vacía operativa. No se insertaron PDFs ni filas de prueba en origen desde herramientas. No hay cambios de contraseñas, permisos, .env, .htaccess, Ferozo ni Cursos.

Review posterior a activación: **APROBADO PARA VF**. Las referencias siguientes a activación pendiente son antecedentes superados por esta ejecución autorizada. Se conservan las 64 comprobaciones del ensayo aislado; las 91 comprobaciones de activación son un conjunto adicional. No repetir la migración para comenzar VF.

## VF-REGLAMENTO-1 — Carga y lista por Admin/Comité

1. Ingresar como Admin y abrir Programa → Reglamento (http://localhost/antropologiaIntranet/form-doc/reglamento.php). Si hay caché anterior, recargar con Ctrl+F5. Debe aparecer Agregar; sin documentos debe indicar lista vacía.
2. Pulsar Agregar: debe abrir el formulario y enfocar Título. Escribir «PRUEBA — Reglamento Admin» y seleccionar un PDF no vacío de hasta 5 MiB. Guardar una vez. Debe mostrar confirmación y el título en la lista.
3. Recargar la página y pulsar ese título. Debe descargar un PDF cuyo contenido coincida con el adjuntado.
4. Ingresar como Comité. Agregar otro PDF con título «PRUEBA — Reglamento Comité». Al recargar deben aparecer ambos títulos, el más reciente primero; ambos deben descargarse.
5. Intentar una carga nueva con un archivo .txt: debe mostrar un mensaje o impedir el envío, sin agregar una fila. Cancelar el formulario.

Confirmar VF-REGLAMENTO-1: PASS o indicar paso/mensaje del fallo. Usar documentos ficticios no confidenciales; la carga es persistente y esta ampliación no incorpora eliminación desde pantalla.

## VF-REGLAMENTO-2 — Consulta sin facultad de carga

1. Cerrar sesión e ingresar con una cuenta Estudiante activa que ya tenga acceso a Reglamento, sin roles Admin/Comité.
2. Abrir Reglamento. Debe ver los títulos publicados y descargarlos, sin botón Agregar ni formulario de carga.

3. Repetir con un profesor Aceptado y otro Pendiente o Rechazado, activos y sin Admin/Comité. Programa debe mostrar Reglamento; la interfaz debe listar títulos y descargar PDFs sin Agregar ni formulario. Volver a iniciar sesión después de cambiar estado o rol. La cuenta con Comité retirado puede consultar como Docente activo, pero no cargar.

Confirmar VF-REGLAMENTO-2: PASS o indicar paso/mensaje del fallo. No se amplía lectura Docente a Inactivo ni permisos de otros módulos. Después de ambos PASS se solicitará autorización separada para staging/commit de los nueve archivos.

## Control de alcance

Identificador: ALC-V01-REG-01. Fuente: instrucción del usuario en este chat: «en reglamento debe existir un boton de subida que permita pdf para admin y comite porder dar un titulo que es el que saldra en la lista y al hacer click se descarga el reglamento, esta lista debe crecer a medida agreguen debe haber un boton agregar , es un cambio de alcance pero debe ser administrado».

Se acepta como instrucción de desarrollo del usuario; no acredita un acuerdo comercial independiente con el cliente. Se sustituye la maqueta Item I–IV por un listado persistente. Admin y Comité pueden agregar título obligatorio y PDF obligatorio, con botón Agregar. Los lectores anteriores y, por precisión posterior del usuario, los profesores activos aceptados o no pueden listar y descargar al pulsar el título. No se confunde Reglamento con el texto legal de autoalta.

Límite de esta ampliación: agregar/listar/descargar, PDF hasta 5 MiB, título hasta 180 caracteres, orden de incorporación más reciente primero. No incluye edición, eliminación, reemplazo, versionado, aprobación documental ni categorías. La lista vacía presenta un aviso. Cada carga se publica inmediatamente a los lectores autorizados. Los documentos oficiales deben ser aportados por los responsables; no se fabrican normas.

## Decisión técnica e impacto

Reutilizar Documento y su almacenamiento BLOB ya operativo en Cursos. La consulta READ ONLY confirmó que ya existe reglamento (id_regl, arch_regl) y tiene cero filas. Se adapta esa tabla vacía agregando título, documento con FK RESTRICT y fecha; conserva su PK y deja arch_regl nullable para no guardar rutas públicas. No se crea otra tabla ni se convierte contenido histórico por inferencia. No se agrega una carpeta pública de PDFs ni se modifica Cursos/Documento. Descarga solo por endpoint autorizado que valida integridad y fuerza attachment. Alta transaccional de ambas filas, rollback ante fallo, SQL parametrizado y CSRF ligado a sesión/login. PDF validado por recepción HTTP real, extensión, MIME de contenido, firma y tamaño. Esto no constituye análisis antivirus ni certificación del contenido normativo.

Impactos: adaptación del esquema de reglamento y respaldo que incluya sus filas y BLOBs; consumo hasta 5 MiB por alta; pruebas de upload_max_filesize/post_max_size y max_allowed_packet en destino. No altera filas existentes, relaciones académicas ni contraseñas. No cambia roles. El cambio se registra separado de las correcciones anteriores y de Reportes, que permanece pausado.

Archivos efectivamente creados o modificados: form-doc/reglamento.php, form-doc/scripts/reglamento.js, ajax/reglamento.php, src/Model/Reglamento.php, migrations/TASK-V01-REGLAMENTO-DOCUMENTOS-001.sql, esta Task, docs/governance/REGISTRO-ALCANCE-V01-REGLAMENTO-001.md, docs/TASKS.md y form-doc/header.php. Nueve archivos. Los cuatro documentos previos y las evidencias privadas permanecen fuera del conjunto.

## Validación y secuencia

Migración ensayada en base aislada sin filas reales. Antes de aplicar DDL en localhost: solicitar autorización concreta, respaldar, comprobar que reglamento sigue vacía y con esquema esperado y verificar documento; ejecutar solo el ALTER TABLE y comprobar conservación. Si aparecen filas o columnas distintas, detener y revisar, sin conversión automática. DDL MySQL no revierte con rollback transaccional: no declarar esa garantía. El código necesita la migración para funcionar: no desplegarlo separado de ese paso.

VF propuesta después de activar: Admin agrega un PDF de prueba con título; Comité agrega otro; recargar verifica dos filas; pulsar títulos descarga PDF; lector habilitado descarga sin Agregar. Intentar archivo no PDF debe dar mensaje sin agregar fila. No repetir pruebas de cuentas ya cerradas.

## Evidencia y Review técnico

64 comprobaciones conformes: 45 HTTP reales con cargas multipart, 14 de interfaz en Edge, cuatro de integridad y una de rollback después de insertar Documento y antes de completar Reglamento. Sintaxis de tres PHP y un JS conforme; diff sin errores. El primer ensayo detectó la tabla antigua existente; la migración se corrigió y se volvió a ensayar satisfactoriamente. Ese fallo inicial no se contabiliza como PASS.

HTTP: altas Admin/Comité, lista creciente y persistencia, títulos con apóstrofo y Unicode, descargas idénticas byte a byte por tres actores, attachment/nosniff/no-store; denegación a anónimo y actor sin permiso; escritura denegada a lector; CSRF ausente/incorrecto; título vacío/excesivo/control; PDF ausente/vacío/texto/extensión incorrecta/mayor a 5 MiB; ID manipulado/inexistente y método inválido. El listado solo devuelve ID, título y fecha. Los ensayos usan sesiones sintéticas: la VF comprobará acceso por login real.

Interfaz: Agregar enfoca título, campos obligatorios, multipart con token, refresco y limpieza al guardar, cancelar sin escritura, error conserva borrador, fallo de refresco posterior a guardado avisa no repetir la carga, título escapado mediante textContent y lector sin formulario. La autorización de escritura se exige también en backend.

Integridad: FK impide borrar Documento referenciado, dos altas producen dos documentos sin huérfanos y una alteración deliberada del checksum en ensayo bloquea la descarga; hash restaurado después de esa prueba. La falla transaccional revierte ambas tablas. Fixtures en antropologia_reg_v01_test_20261205_7795b4 con esquema clonado y filas ficticias; router privado de ensayo en loopback, nunca incluido en el proyecto. El servidor de ensayo usa límites suficientes para probar el rechazo de más de 5 MiB por la aplicación.

Conservación: checksums de las 42 tablas reales iguales antes/después; reglamento real permanece vacía con esquema anterior. No se aplica DDL en origen ni se envían correos ni documentos reales. Evidencia privada en v01-reglamento dentro del directorio de visualizaciones de esta sesión, fuera de webroot/Git. Se verificará la configuración de límites PHP/MySQL en el hosting.

Dictamen: **APROBADO PARA ACTIVACIÓN LOCAL TRAS AUTORIZACIÓN Y RESPALDO**, luego VF. No es aprobación de publicación ni de contenido normativo. Texto institucional de autoalta, Reportes y configuración Ferozo conservan pendientes independientes.

## Estimación inicial

Incremento acotado: 3–5 horas de implementación, ensayo técnico, Review y activación/VF local; 30–60 minutos adicionales para verificar límites y descargas en el hosting. Son estimaciones de esfuerzo, sujetas a fallos reales y disponibilidad del entorno; no equivalen a tiempo ya consumido ni a fecha garantizada. Edición/eliminación y otros flujos, si se solicitan, requieren revisión separada de alcance y estimación.
