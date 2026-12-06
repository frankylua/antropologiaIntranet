# TASK-V01-PAQUETE-CANDIDATO-001

Estado: **CERRADA LA REVISIÓN DEL PAQUETE — VF-PAQUETE-CANDIDATO: PASS; INTEGRACIÓN PROPUESTA EN DEVELOP**. 06/12/2026, America/Santiago. Confirmación expresa del usuario. Continúa después del push de 35aac80 confirmado. Sin staging/commit/push, integración ni despliegue de este incremento.

## Cierre e integración propuesta

Revisión posterior de main completada en TASK-V01-REVISION-INTEGRACION-MAIN-001: ensayo aislado con 66 rutas conflictivas y 76 diferencias del árbol de ensayo respecto al candidato. No se modificaron HEAD, refs, índice o árbol de trabajo de origen. main requiere resolución en una Task posterior; develop sigue apto para fast-forward. Se amplía el conjunto documental del próximo cierre a cuatro archivos al incluir esa revisión. Se supera la mención anterior de tres documentos; título propuesto actualizado: «Consolida el candidato v0.1 y su plan de integración Git». Commit e integración siguen pendientes de autorización específica.

Antecedente posterior del usuario: la captura de Ferozo acredita repositorio configurado con main en /public_html/antropologiaIntranet/. main queda identificado como vínculo con el sitio publicado; no se presume si el despliegue es manual o mediante webhook. El usuario solicita acceso mediante subdominio. El plan de destino/APP_URL, preservación de WordPress e instalación actual, entrega filtrada y verificación del mecanismo de despliegue se registra en la guía de candidato. No se configura el hosting ni se hace push a main en esta Task. La integración local propuesta de develop sigue siendo preparación y no sustituye esa salida revisada. La nueva evidencia supera la anterior incertidumbre sobre qué rama figura vinculada en el panel, pero no acredita la automatización.

El usuario confirmó «VF-PAQUETE-CANDIDATO: PASS» y solicitó llevar el candidato a otra rama, como develop/main/master. Se acepta revisión de archivos del paquete; no es autorización de publicación en Ferozo. Las referencias siguientes a VF pendiente son antecedentes superados.

Consulta de solo lectura de referencias remotas: develop=ee4cdd8a02aac05ff31784179b9457c1f455314b, main=b90f6b4dcebfff6042cd651f0b8040d17d3e7e34; master no aparece entre las ramas consultadas. Coinciden con las referencias locales. develop no tiene commits exclusivos frente al candidato, que tiene 194; git merge-base --is-ancestor develop HEAD conforme. Puede avanzar por fast-forward sin perder historial ni resolver una mezcla de árboles. main tiene 80 commits exclusivos y el candidato 202: no se propone sustituirlo ni fusionarlo automáticamente. No se crea master duplicando el destino por su nombre.

Recomendación: cerrar con commit los tres documentos de este incremento y después integrar localmente el commit resultante en develop mediante fast-forward, previa autorización específica del conjunto. Revalidar cabeza actual, referencia destino, ancestro y que develop no esté ocupado por otro worktree antes de modificarla. Mantener rama de trabajo e historial; sin reset, force-push o eliminación de ramas. La integración será local y no implica push ni despliegue. Antes de publicar develop se debe confirmar si tiene automatizaciones vinculadas; ninguna fue acreditada en esta revisión.

La rama recibe código y documentación versionados. El ZIP, SQL, datos, vendor instalado y configuración privada no se añaden al repositorio. El ZIP identifica el commit de código 35aac80 y permanece válido como artefacto de esa revisión; el nuevo commit documental no altera sus archivos web. La integración futura en main exige revisar sus cambios exclusivos y definir su relación con la rama de publicación y el hosting.

Review: **CONFORME PARA SOLICITAR STAGING/COMMIT DOCUMENTAL E INTEGRACIÓN LOCAL FAST-FORWARD EN DEVELOP**. Conjunto exacto: esta Task, docs/entrega/CANDIDATO-V01-2026-12-06.md y docs/TASKS.md. Título propuesto: «Consolida el candidato v0.1 y documenta su integración en develop». Cuatro documentos previos y artefactos privados fuera del conjunto. Operaciones todavía no ejecutadas; autorización de push/despliegue separada.

## Resultado y Review

ZIP privado de 294 archivos y 3.502.230 bytes desde código Git aprobado y vendor coincidente con lock; 174 rutas seguidas excluidas. ZIP CRC y cada archivo extraído cotejados por SHA-256, recursos indispensables presentes, 184 PHP sin errores y autoload de PHPMailer/modelos efectivo; Reportes desactivado. No se cambió la aplicación ni dependencias. No se incluyen .env privado, SQL ni PDF cargados en el ZIP.

Exportación SQL separada y confidencial: 42 tablas, 396 filas, 51.963 bytes, solo Admin y catálogos/registros técnicos como fue aprobado. Se verificó cada recuento del candidato, presencia de tablas, finalización de dump, ausencia de DROP/CREATE DATABASE/USE y checksums de BD sin cambios. Sin tokens, sesiones o bases SQLite del origen. No se realizó restauración/importación de este SQL en otro motor, ni prueba Ferozo.

Detalle y pendientes en docs/entrega/CANDIDATO-V01-2026-12-06.md. Review explícito: **CONFORME PARA VF-PAQUETE-CANDIDATO COMO ARTEFACTO LOCAL**, sin aprobación de producción. Pruebas de empaquetado no sustituyen compatibilidad de destino, aviso institucional definitivo, configuración segura ni integración de rama. Las referencias posteriores a verificación pendiente son antecedentes de preparación superados por esta evidencia.

VF: revisar ZIP en archivo local y confirmar carpetas admin/ajax/form-doc/src/vendor y .env.example; ausencia de .env privado, docs/migrations, SQL y PDFs de ensayo; SQL separado. No importarlo ni subir archivos al hosting. Confirmar VF-PAQUETE-CANDIDATO: PASS o indicar archivo/criterio que no coincide. No repetir VF CRUD cerradas. Solo después se solicitará autorización Git de tres documentos. Los artefactos y herramientas permanecen fuera de Git.

## Alcance

Construir paquete web desde el código Git aprobado y las dependencias Composer instaladas, manteniendo copia de la base limpia en SQL separado. Sin instalar/actualizar dependencias, modificar aplicación, cambiar .env, datos, roles o Git de publicación. Reportes conserva código y exclusión de interfaz/rutas. No se integra main/master ni se despliega.

Excluir del paquete web .git/metadatos de desarrollo, .env privado, docs del proyecto, migraciones, respaldos/logs/bases SQLite/SQL, PDFs cargados y .DS_Store. Se conservan .env.example sin secretos, composer.json/lock, vendor/autoload y dependencias con sus licencias, protecciones .htaccess y estructura necesaria de archivos. Los directorios heredados archivos, assets y fetchapi no tienen referencias desde PHP/JS/CSS según búsqueda local y quedan fuera del paquete; permanecen íntegros en el repositorio. Las rutas raíz retiradas con respuesta controlada se conservan.

La exportación SQL es confidencial: contiene la identidad y el hash de la cuenta conservada. Se guarda fuera del paquete web y no se incorpora a Git. Se comprobará que el candidato continúe con solo Admin y catálogos, se exportarán las 42 tablas y se verificará que los datos no cambien. No se abre ni empaqueta la base de ensayo histórica como candidato.

## Verificación prevista

Manifiesto de rutas y SHA-256, integridad de ZIP, extracción en carpeta privada y cotejo de bytes, exclusiones efectivas y recursos indispensables presentes. Dependencias instaladas cotejadas con composer.lock, autoload ejecutable y sintaxis PHP del paquete. Exportación con conexión restringida al candidato, lectura consistente y sin credenciales en línea de comandos. Verificación del SQL por tablas/recuentos, no restauración ni ensayo en MySQL 8.4 salvo que se ejecute y documente expresamente.

## Límites y pendientes

Paquete candidato, no autorización de publicación. El texto institucional definitivo y compatibilidad de motor Ferozo siguen pendientes; la configuración de producción, certificado, directorios privados y rama final también requieren sus pasos. Los paquetes se regenerarán si cambia el commit, el aviso institucional, las dependencias o el contenido aprobado. El manual de usuario PDF queda para otra etapa.

Archivos de repositorio previstos: esta Task, docs/entrega/CANDIDATO-V01-2026-12-06.md y docs/TASKS.md. Código, ZIP, exportación SQL, scripts, extracción, manifiestos y configuración privada de ensayo quedan fuera de Git/webroot. Se preservan los cuatro documentos previos no seguidos. Review, evidencia y recorrido de revisión del paquete se completan al terminar. Sin staging/commit/push.
