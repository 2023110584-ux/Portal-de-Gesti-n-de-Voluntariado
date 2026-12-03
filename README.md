
# Portal de Gestión de Voluntariado

Aplicación web desarrollada en Laravel para gestionar convocatorias de voluntariado y registrar postulaciones.

## Funcionalidades

### Visitante
- Consultar convocatorias.
- Ver el detalle de una convocatoria.
- Enviar postulaciones a convocatorias vigentes.
- Registrarse e iniciar sesión.

### Voluntario
- Consultar convocatorias.
- Enviar postulaciones.
- Consultar su historial de postulaciones.
- Cerrar sesión.

### Administrador
- Acceder al panel administrativo.
- Crear, listar, editar y eliminar convocatorias.
- Consultar las postulaciones registradas.
- Cerrar sesión.

## Tecnologías utilizadas

- PHP 8.3 o superior compatible.
- Laravel 13.
- MySQL 8.4.
- HTML, CSS y Blade.
- Laragon.
- Visual Studio Code.
- Git y GitHub.
- PHPUnit.

## Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/2023110584-ux/Portal-de-Gesti-n-de-Voluntariado.git
cd Portal-de-Gesti-n-de-Voluntariado
```

### 2. Instalar dependencias

```bash
composer install
```

### 3. Crear el archivo de configuración

```powershell
copy .env.example .env
php artisan key:generate
```

### 4. Configurar la base de datos

Crear una base de datos en MySQL llamada `voluntariado`.

Configurar los siguientes valores en el archivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=voluntariado
DB_USERNAME=root
DB_PASSWORD=
```

Adaptar el usuario y la contraseña según la configuración local de MySQL.
**Nota:** El puerto de MySQL depende de la configuración
del entorno local. Por defecto se utiliza 3306.
Durante las pruebas con Laragon se utilizó el puerto 3307.
Configurar DB_PORT en el archivo .env según corresponda.

### 5. Ejecutar las migraciones y seeders

```bash
php artisan migrate --seed
```

### 6. Iniciar el servidor

```bash
php artisan serve
```

Abrir en el navegador:

http://127.0.0.1:8000

## Usuarios de demostración

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@voluntariado.test | password |
| Voluntario | voluntario@voluntariado.test | password |

Estas cuentas son únicamente para pruebas locales.

## Pruebas automatizadas

```bash
php artisan test
```

## Base de datos

El archivo `database/script.sql` contiene la estructura de la base de datos.

Las migraciones y seeders permiten generar las tablas y los datos iniciales.

## Documentación

La documentación y las evidencias del desarrollo se encuentran en la carpeta `docs/`.

## Autor

Mario Miguel Salcedo Minaya

Universidad de Huánuco

Ingeniería de Sistemas e Informática - 2026
