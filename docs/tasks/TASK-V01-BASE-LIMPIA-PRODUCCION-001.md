# TASK-V01-BASE-LIMPIA-PRODUCCION-001

Estado: **CERRADA FUNCIONALMENTE EN LOCALHOST — VF-BASE-LIMPIA: PASS**. Confirmación expresa del usuario el 06/12/2026, America/Santiago. El usuario autorizó crear la copia limpia y confirmó el recorrido de acceso, grillas vacías, listas conservadas y origen intacto. Review técnico conforme. Sin staging/commit/push ni despliegue.

## Cierre confirmado y ajuste editorial

El usuario confirmó después de reactivar el ensayo «todo funcionando, vamos al siguiente paso»: se acepta también la presentación de menú «Listas» y título «LISTAS FORMULARIOS». Queda completo el cierre funcional y visual del conjunto. El siguiente paso es solicitar autorización separada de staging/commit de los cinco archivos revisados; no se interpreta esa confirmación como autorización Git ni despliegue.

Continuidad de revisión visual: el usuario informó que la página no recargaba después del cierre de VF. Se confirmó que el servidor aislado estaba detenido y se reactivó en el mismo puerto 18766 para que pudiera revisar las etiquetas nuevas. Login HTTP 200 comprobado. La detención mencionada abajo describe el cierre anterior; el ensayo vuelve a quedar activo temporalmente. Sin cambio de datos, credenciales ni .env y sin retirar el PASS ya confirmado.

El usuario confirmó «VF-BASE-LIMPIA: PASS». Las referencias siguientes a VF pendiente quedan superadas; se conservan como antecedentes los conjuntos 154/154 de creación, ocho de modelos, 14 HTTP y la corrección de recursos del router aislado. El servidor de ensayo se detiene después de esta confirmación. La base candidata permanece disponible en MySQL; no se cambia .env ni se importa al hosting.

En el mismo mensaje el usuario solicitó un ajuste rápido de textos: menú «Listas» y título «Listas formularios». Se cambian únicamente las etiquetas de form-doc/header.php y admin/act.list.php; mismo enlace, permisos, formularios y lógica. El título conserva el estilo de mayúsculas de la página. Este cambio editorial no altera la base ni requiere otra VF de datos. Se verifica sintaxis y diff; no se agregan tests que reproduzcan dos cadenas.

Review final del conjunto: **CONFORME PARA SOLICITAR STAGING Y COMMIT**. Diff real de vistas limitado a ambas etiquetas, dos PHP sin errores y diff sin fallos de whitespace. Los tres documentos registran decisiones, ejecución y VF; no incluyen credenciales ni detalle personal. Servidor aislado detenido después del PASS. El candidato permanece disponible en BD; los respaldos y herramientas privadas no forman parte de la entrega Git.

Alcance final para revisión de Git: cinco archivos, los tres documentos de esta preparación/inventario (esta Task, TASK-V01-INVENTARIO-DATOS-PRODUCCION-001.md y docs/TASKS.md) y las dos vistas de etiquetas. Evidencias, scripts, respaldos y configuración de ensayo privados quedan fuera, junto con los cuatro documentos previos. Título propuesto: «Documenta la base limpia y simplifica los textos de Listas». Staging/commit requieren autorización separada; este PASS no autoriza push ni publicación.

## Ejecución autorizada y Review

Preflight repetido conforme: 42 tablas, rol administrativo inequívoco y 393 filas de catálogos/estructura. Se generó respaldo privado completo del origen con mysqldump, verificando salida, presencia de las 42 tablas, SHA-256 y checksums de origen iguales durante el respaldo. El reporte source-verification-backup.json referencia el archivo confidencial; fuera de Git/webroot. No se afirma ensayo de restauración de este nuevo respaldo.

Se creó una sola base nueva antropologia_v01_candidato_20261206, sin sobrescribir otra. Se clonaron las 42 tablas y se cargaron exclusivamente los 15 catálogos/registros técnicos y las tres filas de identidad. Resultado: una cuenta, un perfil administrativo y un permiso Admin; 393 filas de referencia/estructura; otras 24 tablas vacías. Ningún Docente, Estudiante, antecedente, documento BLOB ni auditoría anterior quedó en el candidato. Los nueve valores de ensayo se omitieron, conservando Sin asignar y Pueblo estructural. El original permanece intacto, incluidos archivos históricos y documentación.

Postflight 154/154 conforme: recuentos previstos por tabla, checksums de origen, único login/rol, igualdad de correo/hash en memoria sin mostrarlos, Argon2id, integridad de los marcadores y todas las FK declaradas. Ocho lecturas de modelos reales conformes: Admin se resuelve y lista como único; grillas Docente/Estudiante/Cursos/Reglamento vacías, migración de actividad disponible y nueve marcadores técnicos. Un supuesto inicial del fixture esperaba perfil «admin»; se corrigió a «administrativo», valor real del modelo, antes de registrar las ocho conformes; sin cambio de aplicación.

Se habilitó un servidor PHP privado de VF en http://127.0.0.1:18766/form-doc/login.php, enlazado solo a loopback. El router fija en memoria la base candidata y APP_URL propia, con cookie de nombre exclusivo, sesiones y límites de acceso privados. Usa autenticación real, sin bypass ni clave nueva. Mantiene .env operativo sin cambios; no conecta al hosting ni envía correo. Rutas internas, configuración, documentos heredados y operaciones de escritura quedan bloqueados. Es un ensayo local de consulta, no servidor de publicación. Queda activo únicamente para la VF y debe detenerse al finalizar.

14 comprobaciones HTTP de ese entorno conformes: login cargado, cookie aislada HttpOnly/SameSite, redirección de anónimo, rutas privadas bloqueadas, rechazo de escrituras y recursos CSS/JS disponibles. Se conservan por separado los conjuntos de 154, ocho y 14 verificaciones; no se presenta ese ensayo como un login con la contraseña real del usuario ni como prueba en Ferozo.

Dictamen posterior a creación: **APROBADO PARA VF-BASE-LIMPIA**. Las referencias posteriores a creación/autorización pendientes son antecedentes superados. El motor del candidato sigue siendo MariaDB local: compatibilidad de destino y términos institucionales continúan pendientes. No hay importación, cambios de WordPress/correo, ramas Git ni publicación.

## VF-BASE-LIMPIA — Confirmación del candidato vacío

Incidencias del ensayo: el usuario informó primero rechazo de contraseña y luego confirmó que pudo ingresar. Diagnóstico READ ONLY: la cuenta conservada tiene el mismo correo y hash Argon2id en origen/candidato, un único login y rol Admin; no se cambió ni restableció ninguna credencial. El ingreso informado no equivale todavía a PASS de toda la VF.

La captura posterior mostró iconos/Bootstrap cargados, pero sin CSS propio ni logotipos. Se reprodujo 404 en //css/nav.css y las dos rutas //img, mientras sus rutas con una barra daban 200. El router privado de ensayo interpretaba incorrectamente las barras iniciales duplicadas. Se corrigió solo ese artefacto, normalizando el path antes de validar la lista permitida y conservando los controles de acceso. Seis variantes de recursos devolvieron 200 y las 14 comprobaciones HTTP del entorno volvieron a pasar. Sin cambios en aplicación, credenciales, .env ni BD. Corresponde recargar con Ctrl+F5 y continuar VF; no se registra PASS por la corrección técnica.

1. Abrir http://127.0.0.1:18766/form-doc/login.php. Es el ensayo aislado, distinto de localhost/antropologiaIntranet. Ingresar con el correo y contraseña actuales del Admin que se confirmó conservar. No compartir la clave en el chat.
2. Abrir Docentes y Estudiantes: ambas grillas deben estar vacías, sin errores. No agregar, editar o eliminar; el router de este ensayo bloquea escrituras.
3. Abrir Actualizar Listas y consultar Pueblos, Instituciones y Becas: deben cargar sus opciones conservadas. Mi Perfil debe corresponder al Admin esperado. Los catálogos técnicos Sin asignar permanecen ocultos de las opciones.
4. Volver a la URL original http://localhost/antropologiaIntranet/: debe seguir mostrando sus registros anteriores. Cerrar sesión del ensayo después de la comprobación.

Confirmar VF-BASE-LIMPIA: PASS o indicar paso y mensaje del fallo. No cambiar .env ni importar un dump para realizar esta VF. Tras el PASS se detendrá el servidor aislado, se cerrará la documentación y se solicitará autorización separada para staging/commit de los tres documentos.

## Alcance definitivo

Preparar una base candidata independiente con todas las tablas necesarias y solo el Admin confirmado y los valores de referencia. Esta decisión sustituye el plan anterior de conservar registros académicos no marcados: en el candidato todos los demás logins, identidades, perfiles, estudiantes, docentes, antecedentes, cursos, tesis/cotutelas, becas, reglamentos, documentos y auditoría histórica quedan vacíos, tengan o no marcador de prueba. La cuenta sin ficha también queda excluida por este criterio, sin necesidad de identificarla. Se preserva íntegramente el origen de localhost y su historial.

Se conservarán una fila login, una admin y una permiso_login de rol Admin. Correo y hash de contraseña se copian sin alterarlos ni mostrarlos. Se exige que el Admin siga teniendo exactamente ese rol y no un perfil académico; si cambia, detener. No se crean usuarios, claves nuevas ni permisos por inferencia.

Se conservan 15 tablas de referencia/estructura: pais, pueblo, institucion, titulo_grado, financiamiento, nombre_beca, nombre_curso, linea_investigacion, editorial, indizacion, estado_pub, tipo_estudiante, permiso, catalogo_sistema y catalogo_politica. En línea con la instrucción anterior de excluir ensayos, se omiten nueve valores de catálogo ya identificados (cuatro instituciones, dos pueblos, un título, un financiamiento y un nombre de beca). Sus IDs exactos están en el manifiesto privado. Los nueve Sin asignar y Pueblo estructural ID 1 se conservan. Las tablas vacías siguen existiendo con sus claves/índices/restricciones para permitir uso normal del CRUD.

El candidato local previsto es antropologia_v01_candidato_20261206. El script prohíbe sobrescribir una base existente. No cambia .env ni redirige la aplicación actual a ese candidato. Se necesita respaldo verificado del origen antes de crearla. Los PDF de negocio actuales no se trasladan al candidato ni deben incorporarse al paquete de publicación; se conservan sus originales locales. No se borran archivos versionados ni documentación del repositorio. Se conservará la estructura/configuración necesaria de almacenamiento al preparar el paquete. El manual de usuario PDF queda para otra etapa por instrucción del usuario.

## Preflight y límites

Preflight ejecutado solo en lectura contra la base local esperada: 42 tablas, Admin inequívoco, 15 tablas de catálogos/registros técnicos con 393 filas propuestas después de excluir nueve valores de ensayo. Otras 24 tablas vacías; tres tablas de identidad contienen una fila cada una. Nueve valores marcados presentes y coincidencia del rol/perfil administrativo. PHP del script sin errores de sintaxis. No se consultan credenciales durante --inspect.

Script operativo preparado fuera del repositorio/webroot con modo --inspect por defecto y modo explícito de creación autorizada. Copia mediante PDO parametrizado a una conexión de destino independiente; origen en transacción READ ONLY, guardia de host/base, backup requerido, veto a destino existente, clonación de DDL solo en la base nueva y carga de filas seleccionadas con FK activas. Creación de esquema tiene commit implícito y puede dejar una copia incompleta si falla: no borrar/reintentar automáticamente ni presentarla como válida. El postflight previsto comprueba recuentos de las 42 tablas, origen conservado, única cuenta/rol, credencial idéntica sin imprimirla, Argon2id, marcadores estructurales y todas las FK declaradas.

Review de preparación: **CONFORME PARA SOLICITAR CREACIÓN AUTORIZADA DE LA COPIA LOCAL**, condicionado a respaldo reciente y postflight satisfactorio. No se ha ejecutado la copia ni el postflight; no se afirma ensayo integral de este nuevo script. No se ejecutan migraciones en el origen ni se filtra el origen con DELETE/TRUNCATE. Este candidato se generaría sobre MariaDB local; no acredita compatibilidad con MySQL 5.7 de Ferozo ni sustituye la espera de soporte sobre un motor compatible.

## Entregables y secuencia

Artefactos privados v01-base-limpia: prepare-copy.php y copy-plan-private.json con tabla/destino/conteos. Próximo paso tras autorización: respaldo privado, revalidación, creación/carga de candidato, comprobación de conservación/identidad/FK y dictamen. Después, una VF de login con la cuenta conservada y grillas vacías sobre configuración aislada, sin cambiar el .env operativo. No importa datos a Ferozo ni modifica WordPress/correos.

Repositorio: esta Task, la actualización de la Task de inventario y docs/TASKS.md (tres documentos). Cuatro documentos previos y artefactos privados fuera. Sin staging/commit/push ni publicación. No hay una lista de datos de producción efectivamente creada hasta completar el paso autorizado.
