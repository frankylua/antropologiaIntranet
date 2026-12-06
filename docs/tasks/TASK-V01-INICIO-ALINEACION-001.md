# TASK-V01-INICIO-ALINEACION-001

Estado: **CERRADA FUNCIONALMENTE EN LOCALHOST — VF-INICIO-ALINEACION: PASS**. Confirmación expresa del usuario el 06/12/2026, America/Santiago. Review técnico conforme. El usuario priorizó corregir la alineación de los seis iconos del inicio en laptop, después de confirmar el push de Reportes oculto 8781206. Sin staging/commit/push de este conjunto.

## Cierre funcional confirmado

El usuario confirmó «VF-INICIO-ALINEACION: PASS». Quedan aceptadas la alineación visual de los seis accesos en laptop y su navegación conforme al recorrido solicitado. Se conservan las diez combinaciones de actor/ancho verificadas técnicamente. Las referencias posteriores a VF pendiente son antecedentes superados; no se acredita cierre integral de módulos ajenos.

Conjunto preparado para solicitar autorización separada de staging y commit: admin/inicio.php, esta Task y docs/TASKS.md (tres archivos). Título propuesto: «Alinea los seis accesos del inicio en una cuadrícula adaptable». Los cuatro documentos previos y las evidencias privadas permanecen fuera. Este PASS no autoriza staging, commit, push ni publicación.

## Alcance

Solo presentación de admin/inicio.php: reemplazar tres filas independientes (3/2/1) por una cuadrícula Bootstrap compartida. Tres columnas desde 992 px, dos desde 576 px y una en móvil pequeño. Columnas y botones con anchura/altura homogéneas por fila, iconos centrados y separación uniforme de texto. Se conservan IDs, iconos, textos, orden, handlers y destinos actuales. Reportes conserva su condición de exclusión y su código.

No cambia CSS global, cabecera, footer, JS, permisos, BD, catálogos ni otros módulos. Sin migración. Tres archivos: admin/inicio.php, esta Task y docs/TASKS.md. Los cuatro documentos previos y la evidencia privada permanecen fuera.

## Verificación y VF

Comprobación efímera en Edge de diez combinaciones: Admin y Comité en anchos 1366, 1280, 1024, 768 y 390 px. Se usa HTML renderizado por PHP con sesión ficticia en base aislada y Bootstrap/nav.css reales. Todas conformes: seis IDs en orden, tres columnas y dos filas en laptop; dos columnas/tres filas a 768; una columna/seis filas a 390; anchos uniformes, alineación por fila/columna, centrado de texto y anclaje de iconos, sin desbordamiento de los botones. Reportes no aparece en menú ni cuadrícula. Los seis handlers siguen presentes en inicio.js y buttons.js, ambos sin cambios; no se sustituyó la navegación.

Se inspeccionó captura de la cuadrícula en laptop. Los iconos y fuentes externos no se descargan en el fixture: la medición cubre la estructura y sus anclajes, y la VF del usuario confirmará la apariencia final con Font Awesome/Oswald. Los nombres de iconos se conservan en el diff. No se afirma prueba de cada destino mediante click automatizado ni nueva VF integral de módulos.

PHP sin errores de sintaxis, diff conforme y alcance revisado: un archivo de aplicación y dos documentos. Sin modificaciones ajenas, SQL ni escrituras de BD; permisos de inicio y condición Reportes conservados. Review: **APROBADO PARA VF-INICIO-ALINEACION**. Evidencia privada en v01-inicio-alineacion del directorio de visualizaciones; fixture detenido después del ensayo. No se agregan pruebas permanentes para esta corrección visual reversible.

VF-INICIO-ALINEACION: como Admin o Comité, recargar Inicio con Ctrl+F5 en laptop. Deben verse tres columnas y dos filas, con Mi Perfil en la segunda fila junto a Calendario y Reglamento. Comprobar que los accesos siguen abriendo sus pantallas. Reducir el ancho: se adapta a dos o una columna sin solapamientos. Confirmar PASS o indicar ancho/captura del fallo.
