# Anexo A. Tabla de avance - Hito 3

**Proyecto:** Portal de Gestión de Voluntariado
**Alumno:** Salcedo Minaya Mario Miguel
**Docente:** Mg. Omar Sulca Correa
**Fecha:** 03/12/2026

## Tabla de avance

| Funcionalidad | Peso | Cumplimiento | Aporte | Commit o PR |
|---|---|---|---|---|
| Lista de convocatorias | 10% | 100% | 10% | PR #5 |
| Detalle de convocatoria | 10% | 100% | 10% | PR #5 |
| Postulación con validación y guardado en BD | 20% | 100% | 20% | PR #5 |
| Registro e inicio de sesión | 15% | 100% | 15% | a8eec1f, PR #6 |
| Control de roles (admin / voluntario) | 10% | 100% | 10% | 27a5f5b, bd7d74e, a4dd9ae, 7763e15, PR #6 |
| Admin ve las postulaciones | 10% | 100% | 10% | PR #8 |
| CRUD de convocatorias (admin) | 15% | 100% | 15% | feature/mejora-diseno |
| Menú con login / logout | 5% | 100% | 5% | feature/mejora-diseno |
| Historial de postulaciones del voluntario | 5% | 100% | 5% | feature/mejora-diseno |
| **Total** | **100%** | | **100%** | **Avance: 100%** |

Cálculo: 10 + 10 + 20 + 15 + 10 + 10 + 15 + 5 + 5 = 100%.

## Justificación de las funcionalidades completadas

- **Lista de convocatorias:** muestra las convocatorias registradas en la base de datos, ordenadas por fecha.
- **Detalle de convocatoria:** muestra el título, descripción, fecha y ubicación de cada actividad.
- **Postulación:** valida nombre, correo y motivo, y guarda los datos en la tabla `postulacions`.
- **Registro e inicio de sesión:** permite crear cuentas e iniciar sesión con contraseña protegida mediante bcrypt.
- **Control de roles:** el middleware `VerificarRol` restringe el acceso según el rol del usuario.
- **Admin ve las postulaciones:** el administrador puede consultar las postulaciones registradas.
- **CRUD de convocatorias:** el administrador puede listar, crear, editar y eliminar convocatorias.
- **Menú con login/logout:** muestra las opciones de navegación según la sesión y el rol del usuario.
- **Historial del voluntario:** permite consultar las postulaciones realizadas por el usuario autenticado.

## Mejoras adicionales

- Diseño sencillo y uniforme mediante un archivo CSS compartido.
- Mejora de los formularios de registro, login y postulación.
- Mejora de las vistas administrativas.
- Validación de convocatorias vencidas.
- Restricción de postulaciones a convocatorias con fecha anterior al día actual.
- Incorporación de pruebas automatizadas.
- Limpieza de archivos temporales del repositorio.

## Resultados de las pruebas

Se ejecutó el comando `php artisan test`.

| Prueba | Resultado |
|---|---|
| Prueba unitaria de Laravel | Aprobada |
| Respuesta de la página principal | Aprobada |
| Listar convocatorias | Aprobada |
| Postular a convocatoria vigente | Aprobada |
| Rechazar postulación a convocatoria vencida | Aprobada |
| Restringir acceso administrativo al voluntario | Aprobada |

Resultado: 6 pruebas aprobadas, 0 fallidas y 9 aserciones.

Tiempo de ejecución: 1.73 segundos.

Commit de pruebas automatizadas: `99627b4`.

## Evidencias

Capturas anteriores en `docs/hito3/capturas/`:

- `01-error-showlogin.png`
- `02-login-formulario.png`
- `03-lista-convocatorias.png`
- `04-formulario-postulacion.png`
- `05-usuarios-bd-bcrypt.png`
- `06-login-incorrecto.png`
- `07-admin-postulaciones.png`
- `08-historial-commits.png`
- `09-datos-en-accion.png`

Informe: `docs/hito3/informe-evidencias.docx`

Las nuevas capturas de las mejoras y pruebas se incorporarán a la carpeta de evidencias.

## Conclusión

Se completaron las nueve funcionalidades planificadas en la tabla de avance, alcanzando un cumplimiento del 100%.

Las funcionalidades fueron verificadas mediante pruebas manuales y automatizadas.

Queda pendiente finalizar la documentación, organizar las evidencias e integrar las mejoras a la rama principal del repositorio.