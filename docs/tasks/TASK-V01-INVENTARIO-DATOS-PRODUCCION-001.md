# TASK-V01-INVENTARIO-DATOS-PRODUCCION-001

Estado: **INVENTARIO COMPLETADO — CRITERIO DE EXCLUIR TODOS LOS ENSAYOS CONFIRMADO; MANIFIESTO PROVISIONAL PREPARADO**. 06/12/2026, America/Santiago. El usuario autorizó «avanzar con la prioridad» de inventariar registros de prueba mientras espera respuesta del proveedor sobre el motor de BD y luego indicó «todos los ensayos y documentacion incluida». La selección se refiere a una futura copia de producción; no se modifica origen ni se ejecuta limpieza, inactivación, reasignación, importación o publicación en esta Task.

## Decisión posterior al inventario

El usuario confirmó posteriormente «VF-BASE-LIMPIA: PASS». Queda aceptado el candidato inicial de solo Admin confirmado y catálogos, conservando el origen. El inventario y los planes parciales son evidencia histórica; no se ejecutó limpieza sobre la base original. El cierre y el ajuste editorial de etiquetas están registrados en TASK-V01-BASE-LIMPIA-PRODUCCION-001. Sin staging/commit/push ni autorización de despliegue por esta aceptación.

Ejecución posterior autorizada: la copia inicial vacía de negocio se creó en una base independiente conforme a TASK-V01-BASE-LIMPIA-PRODUCCION-001. Origen conservado, 154 comprobaciones de creación y 8 + 14 de lectura/entorno conformes; VF-BASE-LIMPIA pendiente. La selección por marcadores del informe inicial se conserva como evidencia y no representa el candidato final: este solo contiene el Admin confirmado y catálogos/registros técnicos. Sin eliminar registros de localhost ni archivos del proyecto.

Decisión final del usuario: «solo dejar cuenta 26 y el contenido de las listas de valores». La salida pasa a una base inicial vacía de negocio con solo Admin confirmado y catálogos válidos/estructurales. Se superan la revisión pendiente de la cuenta sin ficha, la selección individual de antecedentes y la clasificación de los PDF: todos quedan fuera del candidato, conservados en el origen. La preparación y autorización de creación se detallan en TASK-V01-BASE-LIMPIA-PRODUCCION-001; el inventario anterior queda como evidencia, no como manifiesto de selección vigente. Sin escrituras de origen ni creación de copia dentro de esta anotación.

Actualización: el usuario confirmó expresamente conservar la cuenta administrativa identificada en el plan privado para producción. Se registró la decisión y se comprobó contra el inventario que corresponde a un Admin sin marcador. Se preservarán su identidad y rol; no se consultan ni modifican contraseñas. Quedan pendientes la cuenta sin ficha y la clasificación de documentos. Las referencias siguientes a selección de Admin pendiente son antecedentes superados; los identificadores individuales se mantienen fuera del repositorio.

El criterio de salida confirmado es excluir todos los ensayos. Al solicitar precisión sobre documentación, el usuario indicó «Se debe generar un pdf de manual de usuario pero eso puede ser en otra etapa». Se registra el manual de usuario PDF como entrega futura, sin generarlo ni convertirlo en condición de esta revisión. La documentación técnica existente se preserva en el repositorio; no se interpreta la mención a documentación como permiso para eliminar documentos oficiales o archivos del proyecto.

Plan privado preparado: ocho cuentas candidatas y sus identidades/perfiles/permisos, 13 registros adicionales con marcadores y tres dependencias académicas de esos registros. Dos antecedentes sin marcador utilizan catálogos de ensayo: se propone conservarlos y sustituir exclusivamente esas FK por Sin asignar en la copia, según regla previamente aprobada. Se preservan todos los marcadores estructurales. No se ha creado la copia ni ejecutado SQL de transformación.

Quedan por confirmar en la lista exacta el acceso Admin no marcado que se conservará, la finalidad de una cuenta sin ficha y cuáles PDF corresponden a ensayo frente a documentos oficiales. Metadatos o ausencia de referencia no prueban esa clasificación. El plan concreto y los IDs se entregan solo en Plan_exclusion_ensayos.html y exclusion-plan-private.json, fuera de Git/webroot. El manifiesto es provisional y necesita revalidación del inventario antes de cualquier preparación de datos.

## Alcance y protección

Consulta de localhost c1441353_antr_db, limitada al host local y ejecutada en transacción READ ONLY. Se consultan esquema, claves, metadatos, nombres/títulos necesarios y marcadores de correo solo en memoria. No se selecciona login.pass ni contenido BLOB; no se exportan correos completos, teléfonos, domicilios, documentos de identidad o contraseñas/hashes. Identificadores de la revisión son PK internas y deben distinguirse entre login, usuario, profesor y estudiante.

Ninguna modificación de aplicación, permisos, configuración, SQL/esquema o datos. Los scripts y resultados detallados quedan en el directorio privado v01-inventario-datos de visualizaciones, fuera del webroot/Git. Informe HTML privado para el usuario: Inventario_datos_para_produccion.html. Contiene nombres y relaciones; no publicar ni incluir en paquetes del servidor.

## Resultado

42 tablas; 28 cuentas, 13 perfiles Docente y diez Estudiante. Ocho cuentas candidatas por marcadores explícitos: seis con perfil Estudiante, una con Admin/Docente y otra Admin. Las seis fichas Estudiante están relacionadas como guiadas con el usuario de la cuenta mixta; no excluir a esa cuenta ni reasignar vínculos automáticamente. Se conserva una distinción entre candidato, confirmado y no clasificado: estas ocho todavía requieren decisión del usuario.

20 cuentas sin marcador concluyente, no declaradas históricas o reales por defecto. Una de ellas no tiene ficha usuario/admin, con rol almacenado 3: requiere confirmar finalidad; la ausencia de ficha no demuestra que sea prueba. No se crea un perfil por inferencia.

13 filas adicionales con marcadores en catálogos/antecedentes, sin sumar dos veces filas de identidad: cuatro instituciones, dos pueblos, un financiamiento, un nombre de beca, un título, un proyecto, una publicación y dos tesis. Se enumeran las referencias entrantes y salientes en el informe privado para revisión individual. No se convierten esas dependencias en una lista de eliminación.

Se preservan como estructurales nueve marcadores técnicos de catálogos y Pueblo ID 1. Los seis registros de auditoría de eliminación de catálogo no se clasifican como prueba mediante coincidencias en su JSON histórico. Cero referencias FK declaradas a destinos inexistentes; no equivale a certificar referencias de texto libre, permisos o completitud de fichas.

Tres documentos BLOB, uno sin referencia declarada; cuatro PDF heredados en files/prog_curso y dos filas de curso con arch_prog registrado. Una ruta heredada puede coexistir con id_documento_programa: no se asume que el archivo sea la descarga activa. No se abrió contenido PDF ni se calificó como normativo válido, prueba o prescindible solo por sus metadatos.

## Validación y Review

Inventario repetido después de incluir relaciones salientes y metadatos de archivos; los conteos se mantienen y los checksums de las 42 tablas coinciden antes/después. PHP sin errores de sintaxis. Revisión del script: conexión restringida a origen local, transacción de solo lectura, sin llamadas de escritura ni selección de secretos/BLOB, salida de herramienta limitada a conteos e IDs y detalle personal solo en artefactos privados escapados como HTML. Se cotejan agrupaciones por cuenta y las FK del esquema para no confundir perfiles con identidad o guías con propiedad de una ficha.

Dictamen: **INVENTARIO CONFORME PARA REVISIÓN DE DATOS POR EL USUARIO**. No requiere VF CRUD ni aprueba limpieza o publicación. Una selección textual de marcadores puede omitir datos ficticios o incluir cuentas operativas; la decisión es humana. Alcance de repositorio: esta Task y docs/TASKS.md, solo agregados/limitaciones; sin detalles personales ni archivos privados.

## Decisiones y continuidad

Revisar informe: confirmar tratamiento de seis cuentas de ensayo, definir Admin definitivo y cuentas administrativas candidatas, identificar cuenta sin ficha, decidir sobre los 13 catálogos/antecedentes y comprobar documentos. Consolidar lista exacta de conservar/excluir antes de preparar datos. Se propone trabajar sobre una copia de producción en otra Task autorizada, preservando localhost, auditando relaciones y respaldando antes de cada operación; no se crea ni transforma esa copia dentro del inventario.

La respuesta de soporte sobre MySQL 8.4/MariaDB sigue pendiente. El Word entregado a Coordinación no constituye texto institucional aprobado. No hay staging, commit, push, merge ni despliegue autorizados por este inventario.
