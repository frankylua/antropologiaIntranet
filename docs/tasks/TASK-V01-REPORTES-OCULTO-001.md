# TASK-V01-REPORTES-OCULTO-001

Estado: **CERRADA FUNCIONALMENTE EN LOCALHOST — VF-REPORTES-OCULTO: PASS**. Confirmación expresa del usuario el 06/12/2026, America/Santiago. Fuente: el usuario confirmó «si reportes quedara oculto en esta version pero con el avance intacto». Continúa después del push confirmado de Reglamento 4a15b37. Review conforme. Sin staging, commit, push ni despliegue de este conjunto.

## Cierre funcional confirmado

El usuario confirmó «VF-REPORTES-OCULTO: PASS». Se acepta ausencia del menú y botón para Admin/Comité, conservación de los demás accesos y bloqueo de ambas URLs con aviso de indisponibilidad. Se conservan el avance de Reportes y las 48 comprobaciones técnicas; las referencias siguientes a VF pendiente son antecedentes superados. No se certifica el módulo de generación pausado ni la publicación integral.

Conjunto preparado para solicitar staging y commit: src/Config/ReleaseFeatures.php, form-doc/header.php, admin/inicio.php, admin/filtrar.informe.php, admin/tabla.predefinida.php, esta Task y docs/TASKS.md (siete archivos). Título propuesto: «Oculta Reportes en v0.1 conservando su avance». Los cuatro documentos previos y evidencias privadas quedan fuera. El PASS no autoriza staging, commit, push ni despliegue.

## Alcance autorizado

Excluir Reportes de exposición en v0.1 manteniendo su avance. Una decisión central de publicación, ReleaseFeatures::REPORTES=false, oculta el menú común y el botón del inicio administrativo. Ambas páginas anteriores responden 404 con aviso controlado antes de ejecutar el módulo, también por URL directa. No depende de parámetros del navegador ni concede permisos.

Se conserva todo el cuerpo previo de admin/filtrar.informe.php y admin/tabla.predefinida.php: solo se antepone la guardia. Menú y botón se envuelven en condición, no se eliminan. Los scripts y documentos del análisis de Reportes no cambian. No se desarrolla generación, no se eliminan tablas/archivos/datos y no hay migración. Reanudar requerirá revisar alcance y pruebas y modificar la decisión de publicación en otra Task; habilitarla por sí sola no significa tener generadores terminados.

## Archivos

Siete: src/Config/ReleaseFeatures.php; form-doc/header.php; admin/inicio.php; admin/filtrar.informe.php; admin/tabla.predefinida.php; esta Task; docs/TASKS.md. Cuatro documentos previos sin seguimiento permanecen fuera del conjunto, incluido el análisis y registro de alcance de Reportes. Evidencia privada fuera del webroot/Git.

## Validaciones ejecutadas y Review

48/48 comprobaciones conformes: 24 HTTP con sesiones sintéticas Admin/Comité/Docente pendiente/anónimo, dos rutas y métodos GET/POST/HEAD; seis HTTP anónimas en Apache real de localhost; ocho comprobaciones de render real del inicio Admin/Comité; cuatro de Reglamento por Estudiante lector y Docentes 1/2/3; seis de conservación de cuerpos/scripts/documentos. Los parámetros REPORTES=1 y enabled=true no eluden el bloqueo. Respuesta 404 con texto, no-store y nosniff; HEAD sin cuerpo. No se presentan formularios ni datos del módulo excluido.

Los otros seis botones del inicio y los enlaces de Programa comprobados permanecen visibles. En las páginas de Reportes solo se agregan dos líneas de guardia; el cuerpo anterior coincide con HEAD tras normalizar finales de línea, y los finales originales se preservan usando los hashes previos del archivo. Los dos scripts y los dos documentos previos de análisis/alcance coinciden byte a byte con sus SHA-256 anteriores. Una diferencia inicial de fin de archivo en la edición se corrigió antes del dictamen; no se aceptó como conservación conforme.

Cinco PHP sin errores de sintaxis y git diff --check conforme. Diff revisado: solo cinco archivos de aplicación y dos documentos de esta Task. Los fixtures de páginas usan la base aislada previa con datos ficticios; no crean cuentas ni ejecutan escrituras. La política de bloqueo se ejecuta antes de bootstrap, sesión y consultas del módulo. Sin migraciones ni cambios de BD, .env, .htaccess, login, permisos o Reglamento. No se certifica el funcionamiento del desarrollo pausado.

Dictamen: **APROBADO PARA VF-REPORTES-OCULTO**. Queda pendiente recorrido manual por el usuario; no se presume PASS. Evidencia privada en v01-reportes-oculto del directorio de visualizaciones de la sesión, fuera de webroot/Git. Servidor privado de ensayo detenido al finalizar. No hay staging/commit/push ni aprobación de producción. Para volver a exponer Reportes se revisarán en otra Task el alcance y sus permisos/capacidades, no bastará tratar esta exclusión como cierre funcional de reportabilidad.

## VF propuesta

1. Como Admin y como Comité, recargar el inicio: no debe aparecer Reportes en menú ni Reporte del Programa como botón. Estudiantes, Docentes, Cursos, Calendario, Reglamento y Mi Perfil deben conservar sus accesos existentes.
2. Abrir directamente http://localhost/antropologiaIntranet/admin/tabla.predefinida.php y http://localhost/antropologiaIntranet/admin/filtrar.informe.php. Deben mostrar «Reportes no está disponible en esta versión», sin formularios ni errores PHP. El servidor devuelve 404 de forma intencional.

Confirmar VF-REPORTES-OCULTO: PASS o indicar paso/mensaje del fallo. No reabrir las pruebas ya cerradas de Reglamento ni generar reportes.
