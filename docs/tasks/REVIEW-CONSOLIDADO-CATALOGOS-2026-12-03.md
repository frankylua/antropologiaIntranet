# Review consolidado de catálogos — 03/12/2026

Actualización del 05/12/2026: el usuario solicitó además subir al inicio tras eliminar una opción de cualquier lista. Implementado en los dos JS ya incluidos, sin aumentar los 43 archivos previstos. Review dirigido conforme, sintaxis de ambos JS conforme, diff conforme y regresión existente 17/17 después de corregir la espera de visibilidad del modal en el arnés. El usuario confirmó expresamente **«VF-UX-CIERRE: PASS»**, incluido el nuevo desplazamiento; las nueve VF previas mantienen su PASS. No se modificaron backend/BD/migraciones ni se realizaron operaciones Git de escritura.

## Resultado

**REVIEW TÉCNICO CONFORME — VALIDACIÓN FUNCIONAL COMPLETA DEL CONJUNTO DE CATÁLOGOS EN LOCALHOST.** Seguridad de escritura, Becas CRUD simple y eliminación con Sin asignar tienen nueve VF confirmadas por el usuario. VF-UX-CIERRE también tiene PASS expreso, completando foco/cancelación/formulario/modal y retorno al inicio tras eliminar. El conjunto concreto está listo para solicitar autorización de staging y commit. Esta revisión no autoriza publicación de la versión 0.1 ni resuelve los hallazgos ajenos al alcance.

Base: 855277c, rama refactor/fase-0-seguridad. No se realizó staging, commit ni push. No se repitieron migraciones ni escrituras sobre la BD real durante esta consolidación.

## Conjunto propuesto para commit

42 archivos de las tres Tasks, más este informe: **43 archivos** propuestos. El inventario exacto de los 42 archivos y sus SHA-256 se conserva en consolidated-review-20261203.json, carpeta privada v01-becas-crud-simple del proyecto. Comprende 28 PHP, siete JS, dos migraciones, tres documentos de Task, ADR-004 y TASKS. Este informe agrega el sexto documento del conjunto.

Se preservan fuera de este commit cuatro documentos previos: ANALISIS-REPORTES-PREDEFINIDOS-001.md, REGISTRO-ALCANCE-REPORTES-PREDEFINIDOS-001.md, PREPARACION-PRODUCCION-2026-12-01.md y REVISION-LOCAL-V0.1-SEGURIDAD-2026-12-02.md. No se eliminan ni se consideran aprobados para otro commit. Reportes continúa pausado. .env, respaldos, evidencias privadas y bases sintéticas no forman parte del conjunto; .htaccess está restaurado y no tiene diff.

Título propuesto del commit: `Protege catálogos y conserva antecedentes al eliminar opciones`.

Comportamiento final: SQL de Instituciones parametrizado; CSRF de Instituciones/Títulos/Pueblos; listas con formulario común, edición con foco y confirmación interna; CRUD global de nombres de Becas por Admin/Comité, aporte contextual sin circuito de propuestas; eliminación transaccional que conserva antecedentes y sustituye únicamente las FK por técnicos ocultos; protección del registro estructural de Pueblos. Las guardas de ownership y rol continúan vigentes.

## Evidencia y límites

Sintaxis actual de **28/28 PHP y 7/7 JS** conforme. git diff --check conforme; índice vacío. Se revisaron las integraciones compartidas de footer, CSRF, modal, helper de selectores, payload de Tesis, servicio transaccional, métodos de Becas y endpoints afectados, junto con los Review por Task y sus contratos. No se atribuye a esta consolidación una nueva ejecución de todas las suites históricas.

Las dos activaciones locales tienen evidencia de éxito: Sin asignar 30/30 y Becas CRUD simple 25/25, con respaldos y restablecimiento del acceso. Los archivos de migración mantienen los hashes documentados en sus Tasks. El orden para un destino todavía no migrado es Sin asignar y después Becas CRUD simple; en localhost ambas están aplicadas y no se necesita repetirlas para VF. Esto no autoriza ejecutar SQL en Ferozo.

Confirmaciones recibidas: VF-CAT-ESC-1/2/3, VF-BS-1/2/3 y VF-SA-1/2/3, todas PASS. Pruebas automatizadas y límites de arneses, incluida la primera ejecución interrumpida del modal, están documentados en las Tasks; el resultado técnico no reemplaza la confirmación manual pendiente.

## Última comprobación visual agrupada

VF-UX-CIERRE reúne las comprobaciones aún no confirmadas VF-UX-EDITAR, VF-BECAS-UI y VF-AVISOS-LISTAS. Usar Admin, Ctrl+F5 y datos nuevos:

1. En una lista con suficientes filas, bajar y pulsar Editar: el campo debe quedar visible bajo la cabecera, con el valor y el cursor. Cancelar debe limpiar la edición. Comprobarlo en Instituciones y en Becas.
2. Alternar Becas internas/externas: mismo formulario común y acciones Agregar/Editar/Eliminar, sin controles antiguos de aprobación o unificación. Agregar/editar una opción de prueba no debe abrir aviso nativo de localhost.
3. Desde una posición inferior de la lista, eliminar una opción nueva: confirmación dentro de la página; Cancelar conserva la opción y confirmar la elimina. Tras completarse la eliminación y cerrarse el modal, la página debe subir al inicio y mostrar el resultado. Cubrir Instituciones, Pueblos/Títulos, Financiamiento y ambas categorías de Becas. No usar opciones reales para este caso. Un rechazo/error de eliminación no dispara el desplazamiento de éxito.

Confirmación expresa de VF-UX-CIERRE PASS recibida el 05/12/2026; las tres comprobaciones agrupadas y el ajuste posterior quedan aprobados funcionalmente. El paso siguiente es solicitar autorización de staging y commit para los 43 archivos del conjunto concreto. Push conserva autorización separada conforme al protocolo operativo del usuario. Inventario actualizado de los 43 archivos y sus hashes en consolidated-review-20261205.json, carpeta privada de esta Task; sustituye el inventario anterior para preparar staging. No incluye los cuatro documentos preservados fuera del commit.
