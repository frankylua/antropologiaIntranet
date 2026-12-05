# TASK-V01-URL-BASE-001

Estado: **CERRADA FUNCIONALMENTE EN LOCALHOST — VF-URL-CIERRE: PASS**. Review técnico conforme y validación funcional confirmada expresamente por el usuario el 05/12/2026, America/Santiago. Sin staging, commit ni push.

## Cierre funcional confirmado

El usuario confirmó «VF-URL-CIERRE: PASS»: alta, edición, persistencia al recargar y eliminación de una institución de prueba con el helper actualizado. Las referencias posteriores a esta VF pendiente describen la preparación y quedan superadas. Se conservan las 36 comprobaciones técnicas y los límites del ensayo de dominios simulados; este PASS local no acredita el servidor Ferozo ni cierra módulos ajenos a esta Task.

Conjunto concreto para solicitar staging y commit: js/funcForm.js, form-doc/footer.php, docs/tasks/TASK-V01-URL-BASE-001.md y docs/TASKS.md (cuatro archivos). Título propuesto: «Usa la URL de la aplicación en formularios compartidos». Los cuatro documentos previos de análisis/preparación y las evidencias privadas permanecen fuera. Autorización de staging/commit pendiente; push requiere autorización separada.

## Alcance y prioridad

Continúa el cierre de 0.1 tras aceptar el push de credenciales seguras confirmado por el usuario. Base: 8ab96f5. Se atiende un bloqueo concreto ya identificado en PREPARACION-PRODUCCION-2026-12-01.md: js/funcForm.js fijaba ruta en http://localhost/antropologiaIntranet/, pese a que el footer y el backend utilizan APP_URL. Al publicar en otro dominio/carpeta, consumidores del global ruta podían seguir apuntando al equipo local. Se prioriza esta corrección acotada antes de repetir pruebas de módulos.

No incorpora funcionalidades, permisos, nuevas transiciones Admin/Comité/Docencia ni Reportes. No certifica el cierre integral de Tesis/Cotutela o la descarga de Reglamento, todavía pendientes según la matriz de publicación. No requiere conocer aún la URL definitiva del hosting para corregir la dependencia del localhost.

## Archivos y Review técnico

Cuatro archivos: dos de aplicación y dos de documentación.

| Archivo | Cambio revisado |
|---|---|
| js/funcForm.js | Sustituye únicamente la asignación fija del global ruta. Resuelve ../ desde la URL del propio script, cargado por el footer desde RUTA/APP_URL; conserva esquema, dominio, puerto y carpeta, dejando barra final. Si se ejecuta sin src, usa la ubicación actual como respaldo para los consumidores de páginas bajo admin/form-doc. Conserva nombre y tipo de la variable y todas las funciones. |
| form-doc/footer.php | Versiona funcForm.js con ?v=filemtime, siguiendo el patrón compartido; elimina el marcador ASP.NET literal que no se evaluaba en PHP. No cambia el orden de scripts, tokens, registros técnicos ni consumidores. |
| Esta Task | Alcance, evidencia, límites, Review y VF agrupada. |
| docs/TASKS.md | Prioridad del bloqueo y estado de la corrección. |

RUTA sigue derivando de APP_URL en header/global.php. La configuración debe continuar siendo una URL absoluta de la aplicación con barra final, como requieren los consumidores PHP existentes; no se modifica esa política ni el archivo .env. La ubicación pública esperada del helper continúa siendo js/funcForm.js dentro de la aplicación, sin moverlo a un CDN ni agruparlo en otra carpeta. Este contrato se verificó en sus inclusiones: el único consumidor PHP directo versionado es el footer compartido.

Se revisaron consumidores del global en formularios y navegación: se conserva la concatenación de rutas y la misma base que utiliza el servidor al cargar el script. No se agrega un segundo origen ni un fallback fijo a localhost. js/config.js conserva una asignación histórica, pero no se encontró ninguna inclusión/referencia activa versionada; se deja fuera de este incremento para no modificar un archivo no utilizado. No se afirma que una búsqueda textual sin contexto pruebe la preparación integral del servidor.

## Evidencia ejecutada

Artefactos privados: carpeta v01-url-base del directorio de visualizaciones del proyecto.

- **24/24 Edge headless** en cuatro escenarios sintéticos: localhost con puerto, HTTPS en raíz, HTTPS en subcarpeta anidada y carpeta codificada. Se cargan los scripts reales como recursos externos, de modo que document.currentScript.src corresponde al archivo servido; se verifica ruta y se envía el formulario real de Listas para Instituciones, Títulos y Financiamiento con AJAX simulado, comprobando los destinos. El botón de navegación real a Inicio Admin resuelve la base correcta. Sin errores JS. Todas las solicitudes están interceptadas; no se escribe en datos reales ni se afirma conexión con Ferozo.
- **12/12 render PHP del footer** en cuatro bases: src de funcForm coincide con RUTA, versión numérica de filemtime y ausencia del marcador ASP.NET. El render utiliza la lectura existente del registro técnico; no ejecuta escrituras de negocio. No se imprimen tokens ni cuerpos de configuración.
- node --check de funcForm.js, php -l del footer y git diff --check conformes.

No se repiten suites de contraseñas, catálogos o eliminación que no cambiaron. La prueba manual se limita a un consumidor real de la URL en localhost. No se modifican BD, contraseñas, esquema, .env, .htaccess, infraestructura ni remoto Git.

## Dictamen y única VF

**APROBADO PARA VF-URL-CIERRE.** La dependencia activa de localhost queda retirada dentro del alcance revisado. Las pruebas de dominios simulados no acreditan configuración, extensiones, HTTPS, SMTP o despliegue del hosting real; eso sigue en la preparación del destino.

Recargar con Ctrl+F5 como Admin o Comité. En Listas predefinidas → Instituciones, agregar una opción nueva `VF URL prueba`, editar su nombre y recargar para confirmar persistencia. Eliminar después únicamente esa opción nueva para limpiar la prueba. Debe completarse sin errores de conexión ni seguridad. Confirmar «VF-URL-CIERRE: PASS» o indicar el paso que falla. No es necesario repetir todas las listas ni pruebas de credenciales ya cerradas.

Staging/commit/push requieren sus autorizaciones separadas después del PASS. Retorno técnico: restaurar conjuntamente las dos modificaciones de aplicación con una operación autorizada; no requiere restaurar datos, pero reintroduciría la dependencia fija que bloquea publicación fuera de localhost. No se ejecutó reversión.
