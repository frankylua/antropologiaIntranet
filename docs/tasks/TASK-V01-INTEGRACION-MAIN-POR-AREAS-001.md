# TASK-V01-INTEGRACION-MAIN-POR-AREAS-001

06/12/2026, America/Santiago. Estado: **VF-INTEGRACION: PASS CONFIRMADO POR EL USUARIO — STAGING/COMMIT PENDIENTES DE AUTORIZACIÓN**. Las menciones posteriores a ensayo/resolución/VF pendiente son antecedentes superados por el cierre siguiente.

## Objetivo y base

Preparar la integración revisada del candidato aceptado en develop con main, preservando ambos historiales y las funciones validadas de v0.1. No publicar ni alterar la rama vinculada al hosting durante el ensayo.

Base verificada: HEAD y develop = d4cc9e8c39a76d902224642a4fa61603bcc2a6f1; main = b90f6b4dcebfff6042cd651f0b8040d17d3e7e34. La integración local fast-forward de develop ya se ejecutó con autorización. El usuario indica que el candidato quedó en develop; no se ha vuelto a consultar el remoto en esta Task. El código empaquetado sigue correspondiendo a 35aac80; d4cc9e8 agrega únicamente cuatro documentos.

El ensayo anterior detectó 66 rutas conflictivas y 76 diferencias respecto al candidato. Las cifras se refieren a aquel ensayo, no a un merge nuevo. No equivalen a 66 fallos funcionales. El error remoto de Ferozo sigue sin log y no se atribuye a este diagnóstico.

## Bloque revisado: cambios exclusivos de main

Se examinaron las ocho rutas modificadas solo en main desde el ancestro común. Se compararon además los cambios de index.php y del formulario de programa Docente, que Git podía combinar sin conflicto. Esta revisión no acredita todavía los otros bloques.

| Rutas | Evidencia | Decisión propuesta para el ensayo |
| --- | --- | --- |
| Cuatro archivos en .vs/antropologiaIntranet: FileContentIndex/*.vsidx, v17/.wsuo, v17/DocumentLayout.backup.json y v17/DocumentLayout.json | Metadatos del IDE, ajenos a la aplicación y excluidos del paquete web | No incorporar sus versiones de main al candidato; no ampliar esta Task a limpiar todo el repositorio |
| fetchapi/login.php y fetchapi/usuario.php | main elimina dos archivos vacíos; no se hallaron consumidores en PHP/JS seguidos fuera de documentación/SQL/metadatos | Eliminación admisible en ensayo, sujeta a cotejo de rutas; sin efecto sobre el ZIP, que ya excluye fetchapi |
| fetchapi/estudiante.php | main elimina un prototipo que devuelve datos fijos y contiene CRUD comentado; sin consumidores hallados con la búsqueda de rutas | Eliminación admisible en ensayo, sin alterar ajax/estudiante.php ni sus contratos |
| js/buttons.js | main sustituye rutas por ../ e incluye location.href+'../estudiante/ingr.dat.prog.php', expresión sin asignación. El candidato conserva otra versión; el archivo sí se carga desde footer/login | No trasladar estos cambios automáticamente. Revisar los controles efectivamente usados y la navegación antes de decidir el contenido final. La versión del candidato no queda declarada correcta en todos sus manejadores por esta comparación |
| index.php (cambio automático adicional) | El candidato incorpora bootstrap de sesión/aplicación y Authorization::hasCapability('perfil.ver'); main conserva despacho anterior | Preservar controles del candidato y verificar destinos por rol; no aceptar un resultado automático que los retire |
| form-doc/agr.form.dat.prog.doc.php (cambio automático adicional) | main contiene selector de permisos de sesión que el candidato no tiene | No reintroducir el selector sin contrastar el flujo de cuentas vigente; conservar la separación de roles aprobada |

Se inspeccionó también admin/scripts/listas.js en ambas ramas: main conserva la implementación anterior, mientras el candidato contiene el manejo revisado de respuestas y CSRF de Becas. Su resolución pertenece al bloque Catálogos; no sustituir el archivo por main sin revisar los contratos vigentes.

## Secuencia de resolución propuesta

1. Crear una rama codex/integracion-main-v01 y un checkout aislado bajo el directorio de worktrees autorizado, partiendo de develop. Iniciar allí un merge de main sin commit automático. main, develop y el checkout de uso diario permanecen sin cambios de contenido.
2. Resolver configuración/modelos heredados contra src/bootstrap y src/Model. No restaurar conexiones antiguas ni mostrar sus credenciales. Resolver metadatos sin incorporarlos a la entrega web.
3. Resolver autenticación, sesión, cuentas y navegación: index/login/recuperación/cambio de contraseña, Admin/Comité, grillas, autoalta y estado. Conservar Argon2id, CSRF, protección de intentos y permisos acumulativos validados.
4. Resolver Catálogos y fichas/antecedentes contra las Tasks cerradas: Sin asignar, conservación de relaciones, contratos de respuesta, escape HTML y UX. No volver a diseñar reglas institucionales.
5. Resolver Reglamento y Reportes: mantener carga/descarga PDF autorizada y Reportes deshabilitado con su avance intacto. Cursos debe conservar el comportamiento del candidato; cualquier diferencia que requiera decidir nuevas capacidades queda señalada para consulta, sin inventar permisos.
6. Comparar el árbol resuelto completo con develop, incluyendo archivos que Git combinó automáticamente. Cada diferencia debe tener motivo y validación; no usar sustitución global de una rama. Comprobar que el futuro commit conserve ambos padres/historiales.

## Validación y Review exigidos al ensayo

Inventario completo de conflictos/resoluciones y diferencias finales; ausencia de marcadores de conflicto; sintaxis PHP y JavaScript modificados; autoload y dependencias sin actualizaciones. Pruebas dirigidas a navegación, autorización, CSRF y contratos que efectivamente cambien. Si se necesitan escrituras de BD, emplear una base de ensayo expresamente autorizada, nunca la histórica ni la copia limpia aprobada.

Emitir Review técnico explícito por bloque y global antes de pedir VF. La VF se limitará a comportamiento cambiado o con riesgo identificado; no repetir todos los CRUD aprobados sin motivo. Registrar límites: una revisión estática no demuestra funcionamiento del hosting ni compatibilidad con MySQL 8.4.

## Dictamen actual y límites

**CONFORME PARA PREPARAR UN ENSAYO AISLADO DE RESOLUCIÓN; NO CONFORME TODAVÍA PARA INTEGRAR O DESPLEGAR MAIN.** Diez rutas del primer bloque tienen criterio documentado; las 66 rutas conflictivas requieren resolución y revisión posterior. No hay código cambiado, base modificada, merge iniciado, staging, commit, push o despliegue en esta Task.

La acción siguiente propuesta es ejecutar el ensayo en la rama/checkout aislados descritos. La autorización previa de integración en develop ya se consumó; no se interpreta como autorización para mover main ni publicar. No se solicita una VF de aplicación por este análisis documental. Los pendientes externos de motor compatible, SSL y aviso institucional siguen vigentes y pueden resolverse en paralelo por el usuario/proveedor.

## Ejecución autorizada y resultado del ensayo

El usuario autoriza expresamente «el ensayo aislado de integración con main». Se crea codex/integracion-main-v01 desde develop, en C:/Users/volca/.codex/worktrees/integracion-main-v01/antropologiaIntranet, y se vincula el checkout al chat. Se ejecuta merge --no-commit --no-ff de main, sin hooks ni rerere en esa invocación. HEAD conserva d4cc9e8; MERGE_HEAD contiene b90f6b4. No se crea commit ni se mueve main/develop.

Se reproducen las 66 rutas conflictivas y se revisan 77 rutas en total: las 76 diferencias del árbol anterior más ajax/nombre.curso.php, conflicto modify/delete cuya versión provisional ya coincidía con el candidato. Cada ruta tiene decisión, motivo y blobs de ancestro/main/candidato en resolution-review-private.json, fuera de webroot/Git. No se usa resolución global --ours/--theirs ni se sustituye una rama mediante reset o force-push.

Resultado de código: el árbol revisado conserva el contenido Git de develop en todos los archivos de aplicación, seguridad, configuración y dependencias declaradas. Las únicas diferencias no documentales son tres eliminaciones aceptadas de main: fetchapi/estudiante.php, fetchapi/login.php y fetchapi/usuario.php. Son prototipo sin consumidores detectados y dos archivos vacíos; ya estaban excluidos del ZIP aprobado. Las diferencias de finales de línea de Windows se comparan mediante normalización de Git; vendor se coteja byte por byte y composer.lock por contenido JSON y por árbol Git.

## Review técnico por áreas

| Área | Decisión revisada y evidencia |
| --- | --- |
| Configuración/modelos heredados | Se mantienen retirados config/conexion.php, config/global.php, model/Login_.php y model/Pueblo.php. Se conserva src/bootstrap, configuración privada, PasswordCredentials y modelos actuales. No se muestran literales históricos de conexión ni se copian a la entrega. |
| Sesión, cuentas y acceso | Se conservan Authorization/AcademicSession, CSRF, límites de login, recuperación y hashes Argon2id. Main cambia includes/session_start de las versiones anteriores; no aporta un contrato nuevo que deba reemplazar los actuales. Pruebas locales cubren permisos, capacidad, tokens ligados a login y rechazo de CSRF ausente/erróneo/de otra identidad. |
| Grillas, fichas y antecedentes | Se conservan estados, inactivación, ownership y contratos actuales. Se descarta sustituir el ID de ficha por el booleano isset de main. La preselección de institución ya existe en Grado/Postdoctorado; no se incorporan selector lista_doc sin #, rcargarFichaDoc ni operaciones inconsistentes del código anterior. |
| Catálogos y selectores | Se conservan nombres de campos explícitos, escape CrudHtml, Otro donde corresponde, Pueblo estructural protegido y Sin asignar. No se sustituye ajaxSelect por templateSelect posicional. Se conservan CRUD simple de Becas, CSRF y desplazamiento ya aprobados. Pruebas ejecutadas de selectores y texto adversarial. |
| Inicio y navegación | Se conserva index con bootstrap/capacidad, seis accesos y Reportes oculto. Se descartan rutas relativas anteriores y href+ sin asignación de main. Se ejecutan los seis manejadores de inicio/perfil con base en raíz y subcarpeta. Los manejadores heredados sin consumidores no quedan certificados por esas pruebas. |
| Reglamento, Reportes y Cursos | Se conserva exactamente el comportamiento aprobado en develop: Reglamento dinámico y permisos, Reportes oculto con código intacto y capacidades de Cursos sin rediseño. Pruebas anónimas confirman gates, 401 de API Reglamento, 404 Reportes y 410 de cambio de contraseña heredado. |
| Metadatos y prototipos | Metadatos .vs conservan presencia/ausencia del candidato y siguen fuera del ZIP. Solo se aceptan las tres eliminaciones fetchapi revisadas. No se incorporan documentación privada, SQL, .env ni almacenes de pruebas. |

## Validaciones ejecutadas y límites

- Índice alternativo y objetos privados: cero entradas sin resolver y comparación exhaustiva de árbol contra develop. Árbol de código antes de agregar documentos: e834072ecb54c4fa9ba4ec1fcfae2f176143caea; solo las tres eliminaciones indicadas. Cero marcadores de conflicto en PHP/JS/CSS/HTML seguidos del árbol resultante.
- Sintaxis: 113 PHP y 52 JavaScript del código seguido, sin vendor/metadatos/prototipos retirados, conformes. Los 184 PHP del paquete anterior incluían dependencias y responden a otro universo; no se suman ni se presentan como una prueba nueva.
- 55 comprobaciones dirigidas conformes: 23 JavaScript con ejecución de manejadores/selectores; 15 PHP de autorización/token/hash/configuración de Reportes; cuatro de CSRF; 13 HTTP anónimas. Las rutas internas negadas por el router privado no acreditan reglas .htaccess de Apache.
- Runtime aislado con copia idéntica de vendor; sin .env copiado, sin credenciales reales de BD ni SMTP. No se crean/importan bases ni se mutan datos. No se prueban login real, CRUD, correo o compatibilidad MySQL del hosting en este ensayo.
- Ajustados fixtures del verificador: rutas ya eliminadas/ignoradas en índice privado, finales de línea de composer.lock, respuesta textual de ajaxListas y 401 anónimo de Reglamento. No se cambió la aplicación para hacerlos pasar.

El índice real del worktree conserva las entradas pendientes del merge: la resolución está materializada en archivos y acreditada en un índice alternativo, todavía no registrada mediante git add en el índice real. El merge ya preparó automáticamente las entradas sin conflicto, comportamiento propio de Git; no se presenta eso como staging final aprobado. HEAD/MERGE_HEAD quedan disponibles para que un futuro commit autorizado conserve ambos historiales. No existe aún un commit de merge cuya ascendencia pueda certificarse.

## Dictamen y validación solicitada

**REVIEW TÉCNICO: CONFORME PARA VF-INTEGRACION DEL ENSAYO LOCAL.** No hay cambio de comportamiento en la aplicación respecto a develop y no se solicita repetir VF de CRUD. Cotejo completo del árbol y revisión por áreas sustentan esa conclusión; no significa aprobación de producción.

VF-INTEGRACION: revisar el resumen local Revision_integracion_v01.html y confirmar: rama codex aislada; main/develop conservadas; solo tres prototipos retirados y dos documentos de cierre; pruebas conformes; sin BD/SMTP, push o despliegue. Responder «VF-INTEGRACION: PASS» o indicar discrepancia. Después se solicitará autorización específica para registrar resoluciones, documentos y commit de merge exclusivamente en codex/integracion-main-v01. No mover main ni develop por ese cierre.

Alcance de cierre previsto: tres eliminaciones y dos documentos (esta Task y docs/TASKS.md) en el worktree aislado. Las dos fuentes documentales del checkout habitual se mantienen sincronizadas para continuidad del chat; no se debe generar un segundo commit documental allí por error. Cuatro documentos previos no seguidos y todos los artefactos privados continúan excluidos. Permanecen pendientes motor compatible, SSL, aviso institucional definitivo y publicación revisada.

## Cierre de VF

El usuario confirma expresamente «VF-INTEGRACION: PASS». Acepta la revisión del ensayo; no es una nueva VF de CRUD en XAMPP ni validación del entorno de producción. Se conserva el dictamen técnico y no se repiten pruebas por este registro documental. Siguiente autorización solicitada: staging de las resoluciones revisadas y los dos documentos, seguido de commit de merge en codex/integracion-main-v01. El commit deberá conservar como padres d4cc9e8 y b90f6b4 y coincidir con el árbol final revisado. No incluye mover main/develop, push ni despliegue.
