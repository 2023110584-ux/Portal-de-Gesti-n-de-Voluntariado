# Anexo A. Tabla de avance - Hito 3

**Proyecto:** Portal de Gestión de Voluntariado
**Alumno:** Salcedo Minaya Mario Miguel
**Docente:** Mg. Omar Sulca Correa
**Fecha:** 17/11/2026

## Tabla de avance

| Funcionalidad | Peso | Cumplimiento | Aporte | Commit o PR |
|---|---|---|---|---|
| Lista de convocatorias | 10% | 100% | 10% | PR #5 (feature/modulo-cliente) |
| Detalle de convocatoria | 10% | 100% | 10% | PR #5 (feature/modulo-cliente) |
| Postulación con validación y guardado en BD | 20% | 100% | 20% | PR #5 (feature/modulo-cliente) |
| Registro e inicio de sesión | 15% | 100% | 15% | a8eec1f, PR #6 |
| Control de roles (admin / voluntario) | 10% | 100% | 10% | 27a5f5b, bd7d74e, a4dd9ae, 7763e15, PR #6 |
| Admin ve las postulaciones | 10% | 100% | 10% | PR #8 (feature/admin-postulaciones) |
| CRUD de convocatorias (admin) | 15% | 0% | 0% | Pendiente |
| Menú con login / logout | 5% | 0% | 0% | Pendiente |
| Historial de postulaciones del voluntario | 5% | 0% | 0% | Pendiente |
| **Total** | **100%** | | | **Avance: 75%** |

Cálculo: 10 + 10 + 20 + 15 + 10 + 10 = 75%.

## Justificación de cada funcionalidad completada

- **Lista de convocatorias:** la ruta `/` muestra las convocatorias desde la base de datos (seeder `ConvocatoriaSeeder`).
- **Detalle de convocatoria:** la ruta `/convocatorias/{id}` muestra los datos de una convocatoria.
- **Postulación:** el formulario valida nombre, correo y motivo, y guarda en la tabla `postulacions`.
- **Registro e inicio de sesión:** validan los datos, muestran mensajes de error y guardan la contraseña encriptada con bcrypt.
- **Control de roles:** la columna `rol` en `users` y el middleware `VerificarRol` restringen `/admin` al rol `admin`; un voluntario recibe error 403.

## Evidencias

Capturas en `docs/hito3/capturas/`:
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

## Nota

Quedan pendientes el CRUD de convocatorias, el menú con login/logout y el historial del voluntario (ver plan.md).