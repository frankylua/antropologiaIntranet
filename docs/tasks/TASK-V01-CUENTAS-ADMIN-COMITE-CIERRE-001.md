# TASK-V01-CUENTAS-ADMIN-COMITE-CIERRE-001

Estado: **CERRADA FUNCIONALMENTE EN LOCALHOST — VF-CUENTAS-1 Y VF-CUENTAS-2: PASS**. Confirmación expresa del usuario el 05/12/2026, America/Santiago. Review técnico conforme. Sin staging, commit ni push de este conjunto.

## Cierre funcional confirmado

El usuario confirmó «VF-CUENTAS-1 y VF-CUENTAS-2: PASS». Quedan aceptados los recorridos de creación/edición/acceso de Comité, adición de Docencia, conservación de acceso administrativo con Docente inactivo, reactivación y retirada exclusiva del rol administrativo conservando Docencia. Las referencias posteriores a VF pendiente son antecedentes superados por esta confirmación.

Conjunto preparado para solicitar staging y commit: src/Model/Admin.php, admin/scripts/admin.js, admin/scripts/perfil.js, admin/perfil.php, admin/ver.admin.php, form-doc/header.php, esta Task, TASK-EPIC001-AUTORIZACION-CUENTAS-ADMIN-COMITE-INTEGRAL-001.md y docs/TASKS.md (nueve archivos). Título propuesto: «Cierra cuentas Admin y Comité con perfil Docente inactivo coherente». Los cuatro documentos previos y las evidencias privadas quedan fuera. Este cierre no autoriza staging, commit, push ni publicación.

## Objetivo y revisión de alcance

Continuar el cierre de v0.1 tras aceptar el push de 42ae985 confirmado por el usuario. Se retoma la gestión existente y autorizada por TASK-EPIC001-AUTORIZACION-CUENTAS-ADMIN-COMITE-INTEGRAL-001. No se agregan roles ni otra arquitectura de identidad.

Contrato conservado: Admin administra globalmente las cuentas Admin/Comité; Comité gestiona su propio perfil. Agregar Docencia conserva login, correo, contraseña y permiso administrativo, incorpora usuario/profesor y permiso 4 y retira admin al completar la transacción. Retirar el rol administrativo de una cuenta con Docencia conserva su identidad académica y los demás permisos. No se permite autoeliminación ni autorretiro administrativo.

La inactivación de Docentes aprobada posteriormente por el usuario supera la prohibición histórica de eliminación general de cuentas mixtas: se permite inactivar a otro Docente, incluso con rol administrativo, conservando antecedentes y roles. No se permite borrar físicamente sus relaciones. No se introduce otra regla institucional.

Revisión de alcance: seis archivos de aplicación y tres documentos. Se incluye form-doc/header.php, fuera de la lista histórica, únicamente para retirar una línea PHP ejecutable dentro de un comentario HTML que generaba avisos por variable inexistente al abrir el perfil. Se justificó y comprobó con render real de PHP; no cambia menú ni autorización. Permanecen sin cambios Login.php, Usuario.php, Authorization.php, hashing, esquema, .env y .htaccess. No hay migración ni escrituras de herramientas sobre datos de origen.

## Cambios

- src/Model/Admin.php: comunica el estado del perfil Docente ya existente al resolver una cuenta administrativa mixta.
- admin/scripts/perfil.js: escapa los datos personales al renderizar; una cuenta mixta con Docente inactivo permanece en Mi Perfil con datos de solo lectura y conserva acceso administrativo. No ofrece edición ni redirección repetida a Docencia inactiva. El perfil activo mantiene la navegación existente.
- admin/scripts/admin.js: Mi Perfil de la fila propia usa el resolvedor admin/perfil.php.
- admin/perfil.php y admin/ver.admin.php: versionan los scripts modificados con filemtime para servir la corrección.
- form-doc/header.php: retira el comentario que ejecutaba PHP sobre una variable inexistente.
- Esta Task, la Task histórica y docs/TASKS.md: trazabilidad y pruebas de cierre.

## Evidencia y Review técnico

128 comprobaciones conformes: 36 de modelos/transacciones; 68 de endpoints; 21 de interfaz en Edge; tres renderizados reales de PHP (Admin y Comité con Docente inactivo, y Docente activo). Sintaxis conforme de cuatro PHP y dos JS; git diff --check conforme.

Se verifican creación Admin/Comité, claves nuevas con Argon2id, edición sin reemplazar una clave vacía, duplicados sin escrituras parciales, roles y objetivos manipulados, acceso propio, CSRF, respuestas sin contraseñas/hashes, transiciones atómicas y rollback ante fallos intermedios, conservación de roles adicionales e historial académico, bloqueo de acciones sobre la cuenta propia, retiro administrativo y perfil mixto inactivo sin bucle. Los fixtures de endpoints y páginas usan sesiones sintéticas: no sustituyen la prueba manual de acceso real.

Los ensayos mutables se realizaron exclusivamente en una base aislada con esquema clonado y filas ficticias. No se copiaron filas reales. Los checksums de las 42 tablas del origen coinciden antes y después. Evidencias privadas: carpeta v01-cuentas-admin-comite del directorio de visualizaciones de esta sesión; no se incluyen en Git ni se publican.

Review: **APROBADO PARA VF**, con comprobación manual pendiente del flujo de acceso real y de los formularios existentes. No acredita otros módulos ni el destino Ferozo. No reabre Reportes, términos institucionales ni etapas de tesis.

## VF-CUENTAS-1 — Cuenta Comité sin Docencia

1. Como Admin, abrir la gestión de cuentas en http://localhost/antropologiaIntranet/admin/ver.admin.php.
2. Crear una cuenta ficticia de Comité con correo único y una contraseña conocida. Usar datos de prueba, no una cuenta institucional existente.
3. Editar su nombre y guardar sin cambiar contraseña. Recargar y comprobar el nombre guardado.
4. Cerrar sesión e ingresar con la cuenta Comité y la misma contraseña. Abrir Mi Perfil: debe cargar sus datos. No debe disponer de gestión global de cuentas administrativas.

Resultado esperado: alta y edición persistentes, clave conservada y perfil propio accesible. Confirmar VF-CUENTAS-1: PASS o indicar paso y mensaje del fallo.

## VF-CUENTAS-2 — Misma cuenta con Docencia y retirada administrativa

Usar la cuenta ficticia de VF-CUENTAS-1. Se requieren dos sesiones independientes (por ejemplo, ventana normal para Admin y ventana privada para Comité); volver a iniciar sesión en la cuenta de prueba después de cada cambio de estado o rol.

1. Como Admin, en gestión de cuentas elegir Agregar Docencia para esa cuenta. Completar los datos personales y del programa requeridos. El correo debe corresponder a la misma cuenta. Guardar y comprobar que aparece como cuenta con Docencia.
2. Ingresar nuevamente como esa cuenta: Mi Perfil debe abrir la ficha Docente; usar la misma contraseña.
3. Desde otro Admin, abrir la grilla Docentes y cambiar el estado de ese Docente de prueba a Inactivo en Información → Editar Datos Programa. No modificar la propia cuenta del Admin operador.
4. Cerrar sesión de la cuenta de prueba e ingresar otra vez. Debe conservar acceso de Comité. Mi Perfil debe mostrar los datos en modo lectura e indicar que su perfil Docente está inactivo, sin redirección repetida ni avisos PHP.
5. Como Admin, filtrar Docentes Inactivos y reactivar la cuenta de prueba a Aceptado. Comprobar que vuelve al listado activo.
6. En gestión de cuentas administrativas, retirar el rol Comité de esa cuenta y confirmar. Debe desaparecer de esa grilla y conservar su ficha y antecedentes como Docente.
7. Ingresar otra vez con la cuenta de prueba y la misma contraseña: debe acceder como Docente, sin facultades de Comité.

Resultado esperado: una única cuenta durante todo el recorrido, antecedentes conservados y acceso acorde a su estado y roles vigentes. Confirmar VF-CUENTAS-2: PASS o indicar paso y mensaje del fallo. No eliminar físicamente registros para limpiar esta prueba.

## Pendientes

Ambos recorridos manuales confirmados PASS. Pendiente autorización separada para staging y commit de estos nueve archivos. El usuario realiza el push según su protocolo habitual. El texto institucional definitivo, contenido de Reglamento, decisión de Reportes para v0.1 y configuración/verificación del destino mantienen sus pendientes independientes.
