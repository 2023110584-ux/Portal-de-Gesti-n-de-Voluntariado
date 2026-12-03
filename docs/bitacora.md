# Anexo E. Bitácora de desarrollo

**Proyecto:** Portal de Gestión de Voluntariado
**Fecha de actualización:** 03/12/2026

| Fecha | Actividad realizada | Tiempo | Dificultades y solución |
|---|---|---|---|
| 17/11/2026 | Migración de la columna `rol`, middleware `VerificarRol`, seeder con usuarios de prueba, login, registro y panel admin | 1 h 15 min | Llave sobrante en `bootstrap/app.php` y controlador vacío. Se corrigieron y se verificó con `php -l`. |
| 17/11/2026 | Corrección del BOM en archivos PHP, vista de postulaciones del admin, pruebas del flujo y capturas | 1 h | Se guardaron los archivos en UTF-8 sin BOM. |
| 18/11/2026 | Documentación del hito: avance, errores, plan, bitácora y pruebas | Por completar | Organización de la documentación del proyecto. |
| 03/12/2026 | Creación de la rama `feature/mejora-diseno` y mejora del diseño de la página principal | No registrado | Se creó un archivo CSS compartido para unificar el diseño. |
| 03/12/2026 | Mejora de los formularios de postulación, login y registro | No registrado | Se simplificó el diseño de los formularios. |
| 03/12/2026 | Mejora del panel administrativo y las vistas del CRUD de convocatorias | No registrado | Se unificó el diseño y se comprobó la creación, edición y eliminación de convocatorias. |
| 03/12/2026 | Mejora del historial de postulaciones del voluntario | No registrado | Se verificó que el usuario pueda consultar sus propias postulaciones. |
| 03/12/2026 | Validación de convocatorias vencidas | No registrado | Se detectó que era posible postular a convocatorias pasadas. Se agregó una validación de fecha en el controlador y la vista. |
| 03/12/2026 | Pruebas de roles y permisos | No registrado | Se verificaron las restricciones de acceso del administrador, voluntario y usuario sin sesión. |
| 03/12/2026 | Implementación de pruebas automatizadas con PHPUnit | No registrado | Se corrigió el nombre incorrecto de la tabla `postulacions` en las pruebas. |
| 03/12/2026 | Ejecución de pruebas automatizadas | No registrado | Se obtuvieron 6 pruebas aprobadas, 0 fallidas y 9 aserciones. |
| 03/12/2026 | Limpieza del repositorio | No registrado | Se agregó `.phpunit.result.cache` al archivo `.gitignore`. |
| 03/12/2026 | Pruebas manuales de validación de formularios | No registrado | Se comprobó el rechazo de campos vacíos y contraseñas diferentes. |
| 03/12/2026 | Organización de las evidencias | No registrado | Se reunieron 28 capturas y se corrigió su numeración del 01 al 28. |
| 03/12/2026 | Actualización de la documentación del Hito 3 | No registrado | Se actualizaron los archivos de avance, pruebas, errores, plan y bitácora. |

## Resumen del avance

- Avance anterior: 75%.
- Avance actual de las funcionalidades: 100%.
- Pruebas manuales aprobadas: 20.
- Pruebas automatizadas aprobadas: 6.
- Total de casos de prueba aprobados: 26.
- Capturas de evidencia organizadas: 28.
- Rama de trabajo: `feature/mejora-diseno`.

## Actividades pendientes de cierre

- Revisar los informes de Word.
- Actualizar los enlaces del proyecto.
- Subir la documentación y las evidencias a GitHub.
- Integrar las mejoras a la rama main.
- Publicar la versión v1.1.