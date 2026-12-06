# TASK-V01-REVISION-INTEGRACION-MAIN-001

Estado: **REVISIÓN COMPLETADA — MERGE DIRECTO A MAIN OBSERVADO; DEVELOP APTO PARA FAST-FORWARD**. 06/12/2026, America/Santiago. Fuente: usuario solicita avanzar en tareas independientes del hosting/SSL. Solo diagnóstico y planificación. Sin merge, commit, push, checkout, cambios de aplicación o despliegue.

## Base y alcance

Candidato de código 35aac80b9772d8a6693e816311bbfb4c67194932 en refactor/fase-0-seguridad; main=b90f6b4dcebfff6042cd651f0b8040d17d3e7e34; develop=ee4cdd8a02aac05ff31784179b9457c1f455314b. Referencias remotas consultadas antes de este diagnóstico coincidían; revalidar antes de integrar. Ancestro común main/candidato: 69bfc40edb2e47c2041e948ca44c16d3507faf99. main figura configurada en la instalación Git actual de Ferozo; webhook aún no comprobado. El fallo remoto de sincronización sigue sin log técnico aportado y no se atribuye a estos conflictos locales sin evidencia.

Objetivo: identificar el impacto de integrar main y candidato sin reemplazar el historial ni modificar una rama vinculada al sitio. No revisar de nuevo las reglas funcionales ya aprobadas ni resolver conflictos automáticamente fuera de alcance.

## Método y conservación

Inventario de cambios por ruta desde ancestro común, comparación de árboles y patch-id estable de commits no merge. Simulación con git merge-tree --write-tree --name-only --no-messages, escribiendo los objetos nuevos exclusivamente en una carpeta privada mediante GIT_OBJECT_DIRECTORY y usando los objetos del repositorio como alternativos de lectura. GIT_OPTIONAL_LOCKS=0 para evitar refrescos de índice en consultas. No se crea commit de merge ni se modifica una referencia.

Antes/después se cotejan HEAD, main, develop, SHA-256 de índice y status; todos idénticos. Resultado y objetos del ensayo se guardan fuera del webroot/Git en v01-integracion-main. No se imprimen cuerpos de parches ni configuraciones históricas: comparación de patch-id por tubería en memoria y salida limitada a hashes/rutas/conteos. No se extraen versiones conflictivas sobre el proyecto ni se incorpora el árbol de simulación a un paquete.

Fuente del método: documentación oficial de git-merge-tree, https://git-scm.com/docs/git-merge-tree, que describe el cálculo sin leer/escribir índice o árbol de trabajo; se redirige además el almacenamiento de objetos para preservar .git del origen.

## Hallazgos

- main tiene 80 commits exclusivos frente al candidato; el candidato, 202 frente a main. Los 80 parches no merge examinados no encuentran patch-id estable idéntico entre los 202 parches del candidato desde el ancestro. Esto no demuestra que cada funcionalidad sea distinta o faltante: solo descarta asumir duplicación exacta por patch-id.
- Hay ocho rutas modificadas solo en main desde el ancestro y cinco rutas de solapamiento cuyo contenido final coincide en ambas ramas. Las restantes requieren revisar contenido, no solo contar commits.
- Simulación normal de merge: 66 rutas con conflicto, distribuidas en admin (11), ajax (18), form-doc (29), js (2), config heredada (2), model heredado (2) y metadatos .vs (2).
- El árbol de ensayo difiere del candidato en 76 rutas. Entre los cambios sin conflicto reportado aparecen también listas.js, formulario de datos de programa Docente, index.php y buttons.js, además de metadatos y retirada de auxiliares fetchapi. Que Git mezcle automáticamente un archivo no acredita su corrección ni su equivalencia con el candidato validado.
- Los directorios config/model de main pertenecen al modelo de código anterior, mientras el candidato usa src. No restaurar archivos retirados ni sustituir globalmente con --ours/--theirs por conveniencia. Los metadatos .vs no corresponden a una entrega web ni deben reaparecer como parte de una resolución.
- develop no tiene commits exclusivos y es ancestro del candidato (194 commits exclusivos del candidato frente a develop). Su avance mediante fast-forward conserva el historial sin combinar árboles diferentes.

## Dictamen y plan

**OBSERVADO PARA MERGE DIRECTO O DESPLIEGUE DE MAIN.** No ejecutar pull/merge genérico, reset, force-push, reemplazo masivo de archivos o despliegue hasta revisar la resolución. Tampoco se usa este ensayo para diagnosticar el mensaje genérico de Ferozo: falta su log de sincronización.

**CONFORME PARA PROPONER INTEGRACIÓN LOCAL FAST-FORWARD EN DEVELOP**, después del commit documental autorizado y de revalidar referencias/ancestro/worktrees. Esa operación todavía no se ha ejecutado ni autoriza push o publicación. Se conserva main como instalación anterior durante la preparación de nuevo destino. Su futura integración requiere una Task explícita de resolución por áreas y comparación final con el candidato, con validación dirigida de cualquier código que cambie respecto a lo aprobado.

No se propone resolver 66 conflictos en el sitio activo ni convertir develop en despliegue automático sin revisar el enlace del hosting. Se mantienen pendientes el motor de BD compatible, SSL del subdominio, aviso institucional definitivo y mecanismo de entrega filtrada/vendor/configuración privada.

Alcance documental acumulado para el próximo cierre Git: esta Task, TASK-V01-PAQUETE-CANDIDATO-001.md, docs/entrega/CANDIDATO-V01-2026-12-06.md y docs/TASKS.md (cuatro documentos). Cuatro documentos previos y todos los artefactos permanecen fuera del conjunto. No hay una nueva VF CRUD porque no cambia la aplicación. El paquete revisado conserva su PASS y su commit de código original.
