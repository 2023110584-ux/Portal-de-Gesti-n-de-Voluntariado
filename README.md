# Portal de Gestión de Voluntariado

Aplicación web desarrollada en **Laravel** para la difusión de convocatorias de voluntariado y la gestión de postulaciones de voluntarios.


# Descripción del Proyecto

El sistema permite a los usuarios explorar convocatorias sociales activas, consultar sus detalles (descripción, ubicación y fecha) y registrar su postulación en línea mediante un formulario conectado a una base de datos relacional en MySQL.

### Funcionalidades implementadas (Hito 2 - Módulo Cliente)
- **Listado de convocatorias activas:** Visualización dinámica de las oportunidades de voluntariado registradas en la base de datos.
- **Detalle de convocatoria:** Vista individual con información completa de cada actividad.
- **Formulario de postulación:** Registro de voluntarios (`nombre`, `correo`, `motivo`) vinculado mediante clave foránea (`convocatoria_id`) a cada convocatoria.
- **Persistencia y datos de prueba:** Migraciones estructuradas y *seeders* (`ConvocatoriaSeeder`) con convocatorias iniciales.



# Tecnologías Utilizadas

- **Backend:** PHP 8.x / Laravel
- **Frontend:** Blade Templates, HTML5, CSS3
- **Base de Datos:** MySQL 8.4 (Laragon / HeidiSQL)
- **Control de Versiones:** Git & GitHub (flujo de ramas `main` y `feature/modulo-cliente`)



#Instalación y Ejecución Local

1. **Clonar el repositorio:**
   ```bash
   git clone [https://github.com/2023110584-ux/Portal-de-Gesti-n-de-Voluntariado.git](https://github.com/2023110584-ux/Portal-de-Gesti-n-de-Voluntariado.git)
   cd Portal-de-Gesti-n-de-Voluntariado