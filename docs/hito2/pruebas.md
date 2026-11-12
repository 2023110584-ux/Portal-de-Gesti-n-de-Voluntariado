# Casos de prueba manuales - Módulo Cliente

| N.º | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Listado de convocatorias | Ingresar a la ruta principal `/` del portal | Muestra las 4 convocatorias cargadas desde la base de datos / Se visualizan correctamente con título, fecha y ubicación | Aprobado |
| 2 | Ver detalle de convocatoria | Hacer clic en "Ver detalle y postular" en una convocatoria | Abre `/convocatorias/{id}` con la información completa y el formulario / Carga la vista individual sin errores | Aprobado |
| 3 | Registro exitoso de postulación | Llenar nombre, correo válido y motivo, luego enviar | Guarda el registro en MySQL y muestra "¡Tu postulación fue enviada con éxito!" / Registro almacenado y alerta verde visible | Aprobado |
| 4 | Validación de campo vacío | Dejar el campo "Nombre completo" o "Motivo" vacío y enviar | Impide el envío y solicita completar el campo obligatorio / El navegador y el backend validan el campo requerido | Aprobado |
| 5 | Validación de formato de correo | Ingresar texto sin `@` en "Correo electrónico" y enviar | Rechaza el formato inválido y muestra mensaje de error / Formulario bloqueado hasta ingresar un correo válido | Aprobado |