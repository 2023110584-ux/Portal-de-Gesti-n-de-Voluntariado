# Anexo C. Registro de errores corregidos

**Proyecto:** Portal de Gestión de Voluntariado
**Fecha de actualización:** 03/12/2026

| N.º | Error encontrado | Cómo se detectó | Causa y solución | Commit |
|---|---|---|---|---|
| 1 | `Parse error: Unmatched '}'` en `bootstrap/app.php` | Al ejecutar comandos de Laravel y verificar con `php -l` | Existía una llave de cierre adicional. Se corrigió el bloque del middleware. | b8b4cfd |
| 2 | `Call to undefined method AuthController::showLogin()` | Al abrir `/login` en el navegador | El controlador estaba vacío. Se implementaron los métodos de login, registro y logout. | ee2f8ee |
| 3 | `Namespace declaration statement has to be the very first statement` | Al verificar los archivos PHP | Los archivos contenían BOM. Se guardaron en UTF-8 sin BOM. | ee2f8ee |
| 4 | Archivos vacíos `127.0.0.1` y `voluntariado` | Al revisar los cambios en GitHub Desktop | Posible error al pegar un comando. Se eliminaron los archivos antes del commit. | No llegó al repositorio |
| 5 | Diseño diferente entre las páginas del portal | Al navegar por las diferentes vistas | Se creó un archivo CSS compartido y se unificó el diseño de las páginas. | feature/mejora-diseno |
| 6 | Se permitía postular a convocatorias vencidas | Durante las pruebas manuales de postulación | No se validaba la fecha de la convocatoria. Se agregó una condición en el controlador y se ocultó el formulario en las convocatorias vencidas. | feature/mejora-diseno |
| 7 | `SQLSTATE[HY000]: no such table: postulaciones` | Al ejecutar `php artisan test` | Las pruebas utilizaban el nombre `postulaciones`, pero la tabla se llama `postulacions`. Se corrigió la referencia y las pruebas finalizaron correctamente. | 99627b4 |
| 8 | Archivo `.phpunit.result.cache` aparecía como archivo pendiente en Git | Al ejecutar `git status` | PHPUnit genera automáticamente este archivo. Se agregó al archivo `.gitignore`. | da63a80 |

## Resultado final

Los errores registrados fueron solucionados durante el desarrollo del portal.

Se realizaron 20 pruebas manuales y 6 pruebas automatizadas con resultados satisfactorios.

Las pruebas automatizadas finalizaron con 6 pruebas aprobadas y 9 aserciones.

Las correcciones permitieron mejorar el funcionamiento, la presentación y la validación de las funcionalidades del sistema.