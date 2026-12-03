# Anexo B. Casos de prueba

**Proyecto:** Portal de Gestión de Voluntariado
**Fecha de actualización:** 03/12/2026

## 1. Pruebas manuales

| N.º | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
|---|---|---|---|---|
| 1 | Login con contraseña incorrecta | Ingresar un correo válido y contraseña incorrecta | Muestra mensaje de credenciales incorrectas | Aprobado |
| 2 | Postulación válida | Completar y enviar el formulario de una convocatoria vigente | Mensaje de éxito y registro guardado en `postulacions` | Aprobado |
| 3 | Contraseña encriptada | Consultar la tabla `users` | Contraseña protegida mediante bcrypt | Aprobado |
| 4 | Admin ve las postulaciones | Ingresar a `/admin/postulaciones` como administrador | Muestra la tabla de postulaciones | Aprobado |
| 5 | Login con campos vacíos | Enviar el formulario de login vacío | Debe mostrar errores de validación | Pendiente |
| 6 | Registro con contraseñas distintas | Registrar contraseñas diferentes | Debe mostrar un error de validación | Pendiente |
| 7 | Registro válido | Registrar una cuenta con un correo nuevo | La cuenta se crea correctamente | Aprobado |
| 8 | Voluntario intenta acceder a postulaciones administrativas | Abrir `/admin/postulaciones` como voluntario | Error 403 | Aprobado |
| 9 | Acceso administrativo sin sesión | Abrir `/admin` sin iniciar sesión | Redirige a `/login` | Aprobado |
| 10 | Postulación con campo vacío | Enviar una postulación sin motivo | Debe mostrar un error de validación | Pendiente |
| 11 | Crear convocatoria | Registrar una convocatoria desde el panel administrativo | La convocatoria se guarda correctamente | Aprobado |
| 12 | Editar convocatoria | Modificar una convocatoria existente | Los cambios se guardan correctamente | Aprobado |
| 13 | Eliminar convocatoria | Eliminar una convocatoria de prueba | La convocatoria desaparece del listado | Aprobado |
| 14 | Historial del voluntario | Postular con una cuenta de voluntario y abrir `/mis-postulaciones` | Muestra la postulación realizada | Aprobado |
| 15 | Convocatoria vencida | Abrir una convocatoria con fecha anterior al día actual | Muestra aviso de vencimiento y oculta el formulario | Aprobado |
| 16 | Convocatoria vigente | Abrir una convocatoria con fecha actual o futura | Permite realizar la postulación | Aprobado |
| 17 | Voluntario intenta acceder al panel administrativo | Abrir `/admin` como voluntario | Error 403 | Aprobado |
| 18 | Voluntario intenta gestionar convocatorias | Abrir `/admin/convocatorias` como voluntario | Error 403 | Aprobado |
| 19 | Historial sin iniciar sesión | Abrir `/mis-postulaciones` sin sesión | Redirige a `/login` | Aprobado |
| 20 | Administrador intenta acceder al historial del voluntario | Abrir `/mis-postulaciones` como administrador | Error 403 | Aprobado |

## 2. Pruebas automatizadas

Las pruebas se realizaron utilizando PHPUnit y las herramientas de pruebas de Laravel.

Archivos utilizados:

- `tests/Unit/ExampleTest.php`
- `tests/Feature/ExampleTest.php`
- `tests/Feature/VoluntariadoTest.php`

| N.º | Prueba | Resultado | Estado |
|---|---|---|---|
| 1 | Prueba unitaria de Laravel | Ejecución correcta | Aprobado |
| 2 | Respuesta de la página principal | Código HTTP 200 | Aprobado |
| 3 | Listar convocatorias | Muestra la convocatoria registrada | Aprobado |
| 4 | Postular a convocatoria vigente | Guarda la postulación en la base de datos | Aprobado |
| 5 | No postular a convocatoria vencida | El servidor rechaza la solicitud y no guarda registros | Aprobado |
| 6 | Voluntario no accede al administrador | Código HTTP 403 | Aprobado |

Comando utilizado:

`php artisan test`

Resultado obtenido:

- Pruebas aprobadas: 6.
- Pruebas fallidas: 0.
- Aserciones: 9.
- Tiempo de ejecución: 1.73 segundos.

Las pruebas utilizan una base de datos temporal SQLite en memoria y `RefreshDatabase`, sin modificar los registros de la base de datos local.

Commit: `99627b4`.

## 3. Resumen de resultados

| Tipo de prueba | Total | Aprobadas | Fallidas | Pendientes |
|---|---|---|---|---|
| Manuales | 20 | 17 | 0 | 3 |
| Automatizadas | 6 | 6 | 0 | 0 |
| Total | 26 | 23 | 0 | 3 |

## 4. Conclusión

Las pruebas realizadas permitieron comprobar el funcionamiento de las principales funcionalidades del portal.

Se verificó la gestión de convocatorias, el registro de postulaciones, el historial del voluntario y las restricciones de acceso según los roles.

Las seis pruebas automatizadas finalizaron correctamente.

Quedan pendientes tres pruebas manuales de validación de formularios.