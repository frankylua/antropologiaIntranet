# TASK-V01-CREDENCIALES-HEREDADAS-001

Estado: **CERRADA FUNCIONALMENTE EN LOCALHOST — VF-PASS-CIERRE: PASS**. Review técnico conforme, conversión autorizada aplicada y acceso validado expresamente por el usuario el 05/12/2026, America/Santiago. Sin staging, commit ni push.

## Cierre funcional confirmado

El usuario confirmó «VF-PASS-CIERRE: PASS» después de convertir las 23 credenciales heredadas, con resultado 27/27 Argon2id y 55/55 comprobaciones posteriores. Se acepta el acceso con la misma contraseña conocida por el usuario; no se solicitaron claves por chat. Queda cerrado SEC-03 en el inventario local revisado. Las menciones posteriores a esta VF pendiente son antecedentes de preparación y quedan superadas.

Conjunto concreto para solicitar staging y commit: src/Security/LegacyPasswordMigration.php, migrations/TASK-V01-CREDENCIALES-HEREDADAS-001.php, docs/tasks/TASK-V01-CREDENCIALES-HEREDADAS-001.md y docs/TASKS.md (cuatro archivos). Título propuesto: «Protege credenciales heredadas con conversión transaccional a Argon2id». Los cuatro documentos previos de análisis/preparación, las evidencias privadas y respaldos permanecen fuera del conjunto. El cierre no autoriza staging/commit/push ni certifica aún la publicación integral de 0.1 o el inventario del servidor de destino.

## Activación local realizada

Se ejecutó el script CLI revisado únicamente en localhost / c1441353_antr_db. Preflight **11/11**: 27 cuentas, cuatro Argon2id, 23 candidatas heredadas, cero dudosas/inválidas; código igual a los hashes del Review, esquema compatible y ausencia de triggers de login. Mantenimiento HTTP 503 comprobado y ausencia de transacciones ajenas activas. Respaldo completo actualizado de 42 tablas fuera del webroot/Git, con estructura, SHA-256 y ausencia de cambios durante el respaldo verificados. El gate previo a ejecución volvió a comparar datos, inventario y hashes existentes.

Conversión real: **23/23 candidatas convertidas en una transacción**, con verificación de la contraseña original contra cada hash dentro del servicio antes del commit. Resultado: **27 cuentas, 27 Argon2id; cero heredadas, otros hashes, dudosas o inválidas**. No se asignaron contraseñas nuevas ni se publicaron claves o hashes de usuarios.

Postflight **55/55 conforme**: resultado CLI y destino, cantidad convertida, inventario final, cuatro hashes previos intactos vinculados a las mismas cuentas, IDs/correos y demás datos de login conservados, filas de las otras 41 tablas idénticas y esquemas de las 42 tablas sin cambios. Roles y relaciones quedan preservados por la comparación de sus tablas completas. El control de tabla login compara todos sus campos distintos de pass (su estructura actual contiene id_login, correo y pass). No queda transacción abierta.

Se restauró .htaccess byte a byte (SHA-256 765fe82500f254af650a0d06ec25ef42827b36fdf4f581e0fd572c05e8b08cbe) y el acceso volvió a HTTP 200. No se modificaron .env ni Ferozo. Las sesiones existentes no fueron revocadas. Los efectos sobre comparación exacta y enlaces previos de recuperación estaban explicados antes de la autorización y se mantienen documentados abajo.

Código aplicado: LegacyPasswordMigration.php SHA-256 375fad529fad74e168ea9dab2f728e5c8ebf1c05eddfecb592030316c50eb5f0; script de migración SHA-256 61306f55cee9ae659b48dd28c7d204cf9c8c754f9455920e936dd8ec82513e53. Respaldo previo SHA-256 9d825606829a96e4682cc170e55de63c60f9ce6729874d5e2d02e1977bd858ca. Su ruta privada está en source-verification-backup.json; contiene material heredado anterior a la conversión y no corresponde al estado final que se debe preparar para producción.

Evidencia privada en v01-credenciales-heredadas: activation-before.json (digests de datos sin conservar valores de contraseñas), source-verification-backup.json, conversion-cli-result.json, activation-source.json y activation-operation.json. No se copiaron esos archivos al repositorio. Las referencias posteriores a conversión pendiente describen la preparación y quedan superadas por esta activación autorizada.

Siguiente acción: una única VF-PASS-CIERRE de acceso con la misma clave exacta que el usuario ya conoce. Las verificaciones de conversión individual y conservación están automatizadas; no se pide ninguna clave por chat ni inspección manual de hashes. Sin staging, commit ni push.

## Alcance y decisión pendiente

Continúa el cierre de seguridad de 0.1 y atiende SEC-03, tras el push de rutas heredadas confirmado por el usuario. Base: 315b3a8. El usuario autorizó resolver los hallazgos y avanzar con el cierre; convertir datos reales requiere una autorización específica posterior al Review, conforme a su protocolo. No se infiere esa autorización del push ni de VF anteriores.

Diagnóstico actual de localhost: 27 cuentas; cuatro con Argon2id y 23 candidatas heredadas, ninguna vacía/inválida ni de formato dudoso según el clasificador conservador. Columna login.pass VARCHAR(200), tabla InnoDB. El diagnóstico no imprime claves, hashes, correos ni IDs. Antes de ejecutar se repetirá el inventario: no se presupone que el conteo permanezca igual si usuarios cambian sus claves entretanto.

Objetivo: convertir únicamente las candidatas a Argon2id con PasswordCredentials, preservando el valor exacto de la contraseña guardada, IDs, correos, roles y demás datos. No se cambian pantallas, políticas de longitud, login, recuperación o permisos. Los hashes reconocidos existentes se conservan byte a byte. En origen solo hay Argon2id, por lo que el resultado esperado con este inventario es 27 Argon2id y cero heredadas; en otra base, otros hashes reconocidos no se convierten a ciegas.

### Efectos que deben aceptarse antes de ejecutar

- El código heredado compara credenciales sin hash mediante la collation de la BD. Al convertir se exige la contraseña guardada exacta, incluidas mayúsculas, tildes y espacios. No se normaliza ni se asigna una clave nueva. Esto puede rechazar variantes que la comparación anterior aceptaba; quien no conozca el valor exacto debe usar la recuperación existente.
- Los enlaces de recuperación pendientes de cuentas convertidas quedan inválidos porque PasswordReset vincula el ticket al valor previo de la credencial. Se puede solicitar un enlace nuevo. Los tickets de cuentas cuyo hash no cambia no se invalidan por esta migración.
- Las sesiones existentes no se revocan mediante esta herramienta. No se agregan gestión de sesiones, módulos ni cambios fuera de 0.1.
- El respaldo previo contiene credenciales heredadas y debe permanecer privado fuera del webroot/Git. No se entrega ni se imprime en el chat.

## Trazabilidad y Review técnico

Cuatro archivos:

| Archivo | Contrato y revisión |
|---|---|
| src/Security/LegacyPasswordMigration.php | Clasificación conservadora, diagnóstico READ ONLY y conversión transaccional sobre PDO MySQL. Preflight de InnoDB, VARCHAR >=200 y ausencia de triggers de login. Bloquea filas, valida cantidad esperada, convierte solo heredadas, verifica cada clave contra su hash y revalida todas las cuentas/hashes existentes antes del commit. Cualquier fallo revierte la operación completa. No devuelve secretos ni identidades. |
| migrations/TASK-V01-CREDENCIALES-HEREDADAS-001.php | Entry point exclusivamente CLI, diagnóstico por defecto. Ejecución exige --execute, base explícita coincidente con la configuración/conexión y cantidad esperada. Rechaza argumentos desconocidos, duplicados o modos mezclados. Errores controlados sin volcar excepciones SQL. Apache bloquea migrations y el archivo también impide ejecución web. |
| Esta Task | Alcance, efectos, evidencia, Review, procedimiento de activación y una sola VF. |
| docs/TASKS.md | Estado de SEC-03 y autorización de conversión real pendiente. |

El servicio no cambia PasswordCredentials ni la compatibilidad heredada del login durante la preparación. Esta compatibilidad permanece para despliegue/importaciones; no se interpreta como garantía de que una importación manual futura no pueda reintroducir texto. Debe repetirse el diagnóstico en el destino antes de aprobar publicación y verificarse que las altas/ediciones activas siguen utilizando el hasher central.

password_get_info puede reconocer el nombre de un algoritmo incluso con un cuerpo truncado. El clasificador valida además estructura de Argon2 y bcrypt; hashes truncados, formatos con prefijo $ no reconocidos y cadenas con forma de digest hexadecimal se detienen para revisión. Un formato ambiguo no se convierte ni se trata automáticamente como contraseña en claro. La clasificación candidata refleja el contrato actual de autenticación heredada, no una afirmación universal sobre cualquier formato importado.

Solo se actualiza login.pass. El bloqueo y la segunda verificación impiden pisar cambios concurrentes; una espera de bloqueo fallida revierte y exige repetir el inventario. Reejecutar con cero candidatas no cambia hashes ni cuentas. Si aparecen candidatas de revisión o inválidas se detiene toda la conversión, sin omitirlas silenciosamente ni bloquear cuentas con claves aleatorias.

## Evidencia ejecutada

Artefactos privados: carpeta v01-credenciales-heredadas del directorio de visualizaciones del proyecto. Bases MariaDB de prueba creadas con estructura de login y datos exclusivamente sintéticos; no se copiaron filas reales. Los informes almacenan conteos/resultados, no valores reales de credenciales.

- **35/35 modelo/migración**: clasificación, formatos truncados y ambiguos, inspección sin cambios, conteo inesperado, conservación exacta de claves con Unicode/espacios, sensibilidad a mayúsculas, hashes existentes intactos, IDs/correos/tabla adicional intactos, repetición sin cambios, bloqueo de valores dudosos/vacíos, fallo en segunda escritura con rollback de la primera, transacción ajena no tomada, triggers y columna corta rechazados, bloqueo concurrente fallido sin mutaciones y cambio concurrente de clave preservado. Ensayo con distribución 23 heredadas + cuatro Argon2id: 27 Argon2id y cuentas conservadas. Todas las tablas de origen conservaron sus checksums.
- **10/10 autenticación/recuperación integradas**: find/finalize vigentes sobre credenciales convertidas, clave incorrecta y variante de mayúsculas rechazadas, collation del correo conservada, hash actual no reescrito, enlace de recuperación anterior inválido tras conversión, enlace nuevo válido, cambio de contraseña y acceso posterior correctos. Solo correo simulado y almacén privado sintético.
- **21/21 consola/HTTP**: diagnóstico por defecto y explícito, ayuda, once casos de argumentos inválidos, base errónea, conteo inesperado, ausencia de conversión ante rechazo, ejecución CLI en base sintética y repetición sin cambios. Acceso HTTP al script y al servicio rechazado por Apache con 403.
- Dos PHP sin errores de sintaxis; git diff --check conforme. No se ejecuta --execute contra origen durante esta preparación. Diagnóstico real final: 27 total, cuatro Argon2id, 23 candidatas, cero dudosas y cero inválidas.

En la primera ejecución del ensayo se detectó y corrigió la identificación de un Argon2 truncado como reconocido; se repitió la suite con la corrección. Otro intento del fixture falló porque MariaDB no permite CHECK sobre su columna AUTO_INCREMENT; se ajustó exclusivamente la restricción sintética para inyectar el fallo mediante el correo ficticio. La suite final pasó con las guardas descritas; no se omitieron esos casos ni se cambiaron credenciales reales.

## Dictamen y activación propuesta

**APROBADO PARA CONVERSIÓN LOCAL TRAS AUTORIZACIÓN EXPRESA; NO EJECUTADA EN ORIGEN.** Se revisaron ambos PHP completos, el uso del hasher central, los errores y límites transaccionales, y la integración con find/finalize y los tickets de recuperación. No se aprueba aún publicación integral de 0.1.

Procedimiento autorizado por separado: validar hashes del código revisado; mantenimiento local comprobado; respaldo completo actualizado de la base configurada, verificado y fuera del webroot; comprobar que no existan transacciones ajenas; repetir diagnóstico y cantidad esperada; ejecutar la conversión; verificar cero heredadas/dudosas/inválidas, hashes previos intactos, todas las cuentas y demás tablas/esquemas preservados; restablecer acceso HTTP. El control de respaldo/mantenimiento es parte del procedimiento operativo y no una promesa de validación automática del archivo CLI.

El conteo esperado actual para ejecutar es 23; si cambia, se revisará la diferencia antes de aplicar. No se solicita al usuario una contraseña por chat ni capturas del archivo .env. El usuario solo debe autorizar la conversión descrita y sus efectos.

Antes del commit, una única **VF-PASS-CIERRE** tras la activación: cerrar sesión, ingresar con una cuenta existente de prueba cuya contraseña actual conozca y comprobar acceso con esa misma clave exacta (preferentemente una convertida si conoce su identificación). Las verificaciones individuales de las 23 conversiones, rollback, recuperación y el resto del inventario se automatizan para no pedir claves ni repetir pruebas manuales ya cerradas. Si no puede ingresar, informar el caso sin compartir la clave; la recuperación vigente permanece disponible.

Retorno: un fallo previo al commit de la transacción revierte todo automáticamente. Una restauración posterior requeriría autorización expresa y el respaldo correspondiente, reintroduciría credenciales heredadas y no aprobaría publicación. No se ejecuta reversión ni se ofrece un downgrade de hashes desde una pantalla.
