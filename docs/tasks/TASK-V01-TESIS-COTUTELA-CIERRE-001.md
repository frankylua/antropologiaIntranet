# TASK-V01-TESIS-COTUTELA-CIERRE-001

Estado: **CERRADA FUNCIONALMENTE EN LOCALHOST — VF-TESIS-1 Y VF-TESIS-2: PASS**. Review técnico conforme y ambos recorridos confirmados expresamente por el usuario el 05/12/2026, America/Santiago. Sin staging, commit ni push.

## Cierre funcional confirmado

El usuario confirmó «VF-TESIS-1 y VF-TESIS-2: PASS». Se acepta el CRUD de prueba con Cotutela desde Admin/Comité, la persistencia al recargar, la vista de solo lectura del Estudiante asociado y la gestión desde el Docente Aceptado propio, incluida retirada de Cotutela y eliminación de la Tesis de prueba. Se conservan las 94 comprobaciones técnicas y los límites documentados; las menciones posteriores a estos recorridos pendientes son antecedentes y quedan superadas.

Conjunto concreto para solicitar staging y commit: ajax/tesis.php, src/Model/Tesis.php, form-doc/scripts/tesis.js, form-doc/footer.php, docs/tasks/TASK-V01-TESIS-COTUTELA-CIERRE-001.md y docs/TASKS.md (seis archivos). Título propuesto: «Cierra Tesis y Cotutela con permisos y selección de guías coherentes». Los cuatro documentos previos de análisis/preparación y las evidencias privadas se preservan fuera del conjunto. El cierre no autoriza staging/commit/push ni certifica módulos ajenos o el destino de producción.

## Alcance y fuentes de reglas

Continúa el cierre funcional de 0.1 tras aceptar el push de URL base confirmado por el usuario. Base: 5b1bd8f. Se revisa el CRUD existente de Tesis y su Cotutela opcional, con participantes internos/externos y propiedad académica. No se agregan etapas de tesis, progreso, indicadores ni generadores de Reportes.

Referencias: ACTA-VALIDACION-EPIC003-MATRIZ-GLOBAL-ACTORES-001 establece acceso a Tesis propias para Profesor Aceptado; la regla de inactivación ya aplicada conserva vínculos históricos y excluye nuevos guías no aceptados. Se conserva el contrato operativo existente de ajax/tesis.php: contexto Estudiante de solo lectura, gestión global por Admin/Comité desde ficha Docente, Docente propio con gestión cuando no hay dos guías internos y solo lectura cuando ambos son internos. La revisión no incorpora ADR-003 propuesto como nueva autorización ni desarrolla transiciones de cuentas Admin/Comité.

La consulta READ ONLY del esquema local confirma uq_cotutela_tesis, chk_cotutela_guia_xor y FK del guía de Cotutela, sin duplicidades de Cotutela por Tesis. No hace falta aplicar ni repetir la migración histórica de Cotutela; su instrucción de ejecución manual se conserva. No se ejecuta DDL ni se modifican filas de origen desde herramientas en esta Task.

## Hallazgos corregidos

1. El listado en contexto Estudiante devolvía canUpdate/canDelete verdaderos para Admin/Comité, aunque las escrituras en ese contexto eran rechazadas. Se alinean las capacidades de fila con el contexto de solo lectura. La gestión existente permanece en la ficha Docente.
2. Tesis recibía la opción genérica Otro del helper y agregaba además Otra institución, pero únicamente la segunda activaba el campo y el contrato backend. Se retira la opción no soportada solo de los dos selectores de institución de Tesis/Cotutela.
3. Lookup de profesores y validación de participantes internos no exigían Aceptado. Ahora nuevas asignaciones de guía/coguía/guía de Cotutela exigen estado 2; un envío manipulado se rechaza. Una referencia histórica al mismo guía en el mismo campo se conserva al editar otros datos, aunque su estado haya cambiado. No se reasignan nombres ni IDs por inferencia.
4. El actor Docente podía invocar directamente el endpoint sin comprobar Aceptado. Se exige el estado previsto para ese rol. Los roles globales válidos se resuelven primero, conservando gestión de historial por Admin/Comité aunque un perfil Docente esté inactivo. Se verifica además que un actor Estudiante corresponda a un perfil Estudiante real. El botón de alta permanece oculto hasta obtener contexto autorizado.

## Trazabilidad de archivos

Seis archivos: cuatro de aplicación y dos de documentación. Se preservan los cuatro documentos previos de análisis/preparación fuera del conjunto.

| Archivo | Contrato revisado |
|---|---|
| src/Model/Tesis.php | Nueva consulta docenteAsignable con parámetros y filtro de estado del lookup de profesores. Conserva SQL parametrizado, JOIN históricos, transacciones padre/Cotutela y política de referencias técnicas. No filtra el historial al leer una Tesis. |
| ajax/tesis.php | Perfil/estado del actor, selección de nuevos guías aceptados, conservación de la referencia histórica por campo en UPDATE y capacidades coherentes con contexto Estudiante. No modifica token, ownership, lectura de tesis propias, prohibición de dos guías internos iguales ni las operaciones públicas disponibles. |
| form-doc/scripts/tesis.js | Retira Otro no soportado en instituciones y oculta Agregar hasta resolver contexto. Mantiene creación de instituciones nuevas, participantes internos/externos, payload FormData con referencias retiradas, hidratación, Cotutela opcional y renderizado escapado. |
| form-doc/footer.php | Versiona tesis.js con filemtime para no servir el cliente anterior; orden de scripts y configuración conservados. |
| Esta Task | Reglas, hallazgos, Review, evidencia y dos VF agrupadas. |
| docs/TASKS.md | Estado del cierre, alcance y VF pendientes. |

## Evidencia ejecutada

Artefactos privados en v01-tesis-cotutela del directorio de visualizaciones del proyecto. Se clonó únicamente estructura a una base MariaDB sintética; sin copiar personas, contraseñas o filas reales. Las sesiones de los casos de endpoint son sintéticas y se montan tras bootstrap: prueban los guards/contratos del endpoint, no reemplazan un login real. Las VF cubren la navegación autenticada.

- **70/70 endpoints reales en BD sintética**: anónimo/método, Admin/Comité/Docente propio y Estudiante, estados Docente no aceptados, contextos ajenos y ambiguos, búsqueda y escape de comodines, CSRF, rechazo de guías nuevos no aceptados en los tres campos, mismo guía/coguía, ID y texto simultáneos, CRUD con Cotutela, capacidades de solo lectura en la ficha Estudiante, lectura ajena prohibida, edición de historial inactivo, retirada/reincorporación de Cotutela, regla vigente de dos docentes internos, gestión global, eliminación de padres, instituciones nuevas con apóstrofo, rollback de Tesis/institución nueva al fallar Cotutela y preservación de Sin asignar sin permitir usarlo en nuevas altas. Sin transacciones abiertas ni errores PHP.
- **16/16 Edge headless** con scripts reales y AJAX simulado: opción única y funcional de institución nueva en ambos selectores, campos contextuales, payload de alta con participantes y CSRF, hidratación al editar, desactivar Cotutela, preservar una referencia retirada en FormData sin option, cancelar/confirmar eliminación, vista Estudiante sin acciones y salida escapada, actor sin contexto autorizado sin alta y errores controlados. Red bloqueada; sin escritura en BD real.
- **8/8 comprobaciones READ ONLY finales**: las 42 tablas de origen conservan checksums; los ciclos sintéticos dejan exactamente una Tesis/Cotutela final, sin huérfanos ni duplicados; las tres restricciones necesarias están presentes en origen.
- Tres PHP y un JS sin errores de sintaxis; git diff --check conforme. Se revisaron completos el endpoint, el modelo y el cliente, y el diff del footer y sus consumidores de subject-ready. Índice de Git vacío.

El fixture inicial necesitó obtener dinámicamente el nombre de la PK de estudiante. El primer ensayo del navegador omitía el helper compartido de formato que carga el footer; se corrigió exclusivamente el arnés y se repitió con las dependencias reales antes del resultado final. No se interpretaron esos errores de fixture como defectos del producto ni se omitieron casos.

Las validaciones actuales de fechas/campos y las transacciones existentes se conservan; no se añade un módulo o una política institucional nueva. La selección de estado se comprueba en el endpoint antes de la escritura; no se afirma aislamiento transaccional adicional frente a un cambio de estado exactamente concurrente ni una auditoría exhaustiva de todos los escenarios de concurrencia del CRUD. El retorno de eliminación preserva las relaciones de personas; no elimina profesores o estudiantes.

## Dictamen

**APROBADO PARA VF-TESIS-1/2**, en el alcance vigente de 0.1. Cierre técnico conforme; aceptación funcional pendiente. No se certifican Reportes, otros módulos, texto institucional o servidor destino. No se ejecutan migraciones ni cambios de negocio en origen para obtener este dictamen.

## Dos recorridos de VF

Preparación: Ctrl+F5 y cuentas/fichas exclusivamente de prueba. Usar un Docente Aceptado y un Estudiante de prueba que pueda abrir su ficha académica. No editar tesis históricas reales para esta verificación.

**VF-TESIS-1 — Alta y edición agrupadas por Admin o Comité.**

1. Abrir ficha académica del Docente Aceptado → Tesis → Agregar. Título `VF Tesis`; seleccionar Lugar/Grado, año 2026, institución/país disponibles, fechas de aprobación y defensa válidas y panel `VF Panel`.
2. Buscar y seleccionar al Estudiante de prueba como participante interno. Elegir al Docente de la ficha como Guía y escribir `VF Coguía externo` como contraparte externa. Si el buscador muestra coincidencias, no seleccionar un interno para esa contraparte en este recorrido.
3. Activar Cotutela. Escribir `VF Guía cotutela externo`, elegir Otra institución y completar `VF Institución Cotutela`, fondo `VF Fondo`, ciudad `VF Ciudad` y país disponible. Guardar y recargar: deben verse Tesis y Cotutela con sus datos.
4. Editar título y ciudad, guardar y recargar. Ambos cambios deben persistir. Conservar la Tesis para el segundo recorrido. La opción Otra institución debe abrir su campo; no debe existir un Otro que deje el formulario sin solución.

**VF-TESIS-2 — Visibilidad y cierre con perfiles propios.**

1. Ingresar como el Estudiante asociado y abrir su ficha → Tesis. Debe ver el registro y la Cotutela sin Agregar/Editar/Eliminar.
2. Ingresar como el Docente Aceptado de la prueba y abrir su propia ficha → Tesis. Con la contraparte externa usada en VF-TESIS-1, debe poder editar un dato del registro y consultar el cambio. Desactivar Cotutela, guardar y recargar: la Tesis permanece y Cotutela deja de mostrarse.
3. Eliminar únicamente esa Tesis de prueba y recargar: ya no debe aparecer. No borrar la institución recién creada si no se ha comprobado que es exclusivamente de prueba. Los casos de dos internos, guías inactivos y rechazos manipulados ya están automatizados; no se pide recrearlos en la BD real.

Confirmar «VF-TESIS-1 y VF-TESIS-2: PASS» o indicar paso, rol y mensaje, sin compartir credenciales. Tras el PASS se solicitará autorización de staging/commit del conjunto concreto; push conserva autorización separada.
