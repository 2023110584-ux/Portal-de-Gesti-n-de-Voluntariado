# Anexo B. Casos de prueba

| N.º | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
|---|---|---|---|---|
| 1 | Login con contraseña incorrecta | Entrar a `/login` con un correo válido y contraseña errónea | Muestra "Las credenciales no son correctas." / Se muestra el mensaje | Aprobado |
| 2 | Postulación válida | En `/convocatorias/2`, llenar nombre, correo y motivo y enviar | Mensaje de éxito y registro guardado / Se muestra el mensaje y el registro aparece en la tabla `postulacions` | Aprobado |
| 3 | Contraseña encriptada | Consultar `users` con tinker | La contraseña no está en texto plano / Aparece con formato bcrypt (`$2y$12$...`) | Aprobado |
| 4 | Admin ve las postulaciones | Entrar como admin y abrir `/admin/postulaciones` | Tabla con las postulaciones / Se muestra la tabla con la convocatoria, nombre, correo y motivo | Aprobado |
| 5 | Login con campos vacíos | Enviar el formulario de `/login` vacío | Errores de validación / Se muestran los errores de los campos obligatorios | Pendiente |
| 6 | Registro con contraseñas distintas | En `/registro`, escribir contraseñas diferentes | "Las contraseñas no coinciden." / Se muestra el mensaje | Pendiente |
| 7 | Registro válido | En `/registro`, usar un correo nuevo y contraseña de 8 o más caracteres | Crea la cuenta y entra a la lista de convocatorias / La cuenta se crea y entra a la lista | Pendiente |
| 8 | Voluntario intenta abrir una ruta de admin | Entrar como voluntario y abrir `/admin/postulaciones` | Error 403 / Se muestra el error 403 | Pendiente |
| 9 | Acceso sin sesión | Sin iniciar sesión, abrir `/admin` | Redirige a `/login` / Redirige al formulario de login | Pendiente |
| 10 | Postulación con campo vacío | Enviar el formulario de postulación sin el motivo | Muestra error de validación / Se muestra el error del campo motivo | Pendiente |