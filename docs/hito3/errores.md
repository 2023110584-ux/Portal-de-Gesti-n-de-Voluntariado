# Anexo C. Registro de errores corregidos

| N.º | Error encontrado | Cómo se detectó | Causa y solución | Commit |
|---|---|---|---|---|
| 1 | `Parse error: Unmatched '}'` en `bootstrap/app.php`, línea 19 | Al ejecutar `php artisan make:controller` y con `php -l bootstrap\app.php` | Quedó una llave de cierre de más al registrar el alias del middleware. Se reescribió el bloque `withMiddleware` completo y se verificó con `php -l`. | b8b4cfd |
| 2 | `Call to undefined method AuthController::showLogin()` (error 500 en `/login`) | Al abrir `/login` en el navegador | El controlador estaba vacío, solo tenía el esqueleto de `make:controller`. Se escribieron los métodos de login, registro y logout. | ee2f8ee |
| 3 | `Namespace declaration statement has to be the very first statement` | Con `php -l` después de reescribir `AuthController.php` | `Set-Content -Encoding utf8` de PowerShell agrega un BOM antes de `<?php`. Se guardaron los archivos PHP en UTF-8 sin BOM. | ee2f8ee |
| 4 | Archivos vacíos `127.0.0.1` y `voluntariado` en la raíz del proyecto | GitHub Desktop los mostró como cambios pendientes | Causa probable: una redirección `>` en un comando mal pegado. Se eliminaron antes de hacer commit. | No llegó al repositorio |