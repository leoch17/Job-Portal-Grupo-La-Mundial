# Portal de Empleos - Ruedas La Mundial

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
</p>

<p align="center">
<img src="https://img.shields.io/badge/Main_Stack-Laravel-red" alt="Main Stack">
<img src="https://img.shields.io/badge/Bundler-Vite-646CFF" alt="Vite">
<img src="https://img.shields.io/badge/HTTP_Client-Axios-5A29E4" alt="Axios">
<img src="https://img.shields.io/badge/License-MIT-yellow.svg" alt="License">
</p>

## 🚀 Sobre el Proyecto

**Portal de Empleos Ruedas La Mundial** es una plataforma integral de reclutamiento diseñada para gestionar vacantes y postulaciones de manera eficiente. El sistema permite conectar a profesionales con oportunidades laborales dentro de la organización, ofreciendo una experiencia fluida tanto para el aspirante como para el equipo de RRHH.

Este repositorio contiene una arquitectura monolítica basada en **Laravel**, utilizando **Vite** para la gestión de activos y **Axios** para manejar la interactividad asíncrona en las vistas de Blade.

### Características Principales:

- **Sistema de Roles:** Gestión diferenciada entre usuarios estándar y administradores.
- **Gestión de Vacantes:** CRUD completo de ofertas laborales, categorías y tipos de jornada.
- **Portal Interactivo:** Búsqueda y filtrado dinámico de empleos mediante peticiones asíncronas.
- **Postulaciones y Seguimiento:** Los usuarios pueden aplicar a vacantes y guardar empleos de interés.
- **Panel Administrativo:** Control total sobre las categorías, tipos de trabajo y gestión de postulantes.

---

## 🛠️ Stack Tecnológico

- **Framework:** [Laravel](https://laravel.com/)
- **Frontend:** Blade Templates & Tailwind CSS
- **JS Runtime & Bundler:** [Vite](https://vitejs.dev/)
- **Peticiones HTTP:** [Axios](https://axios-http.com/)
- **Base de Datos:** MySQL

---

## 💻 Instalación y Configuración

Si deseas replicar o contribuir al proyecto localmente, sigue estos pasos:

### Requisitos Previos

- PHP >= 8.1
- Composer
- Node.js & NPM
- MySQL

### Pasos

1.  **Clonar el repositorio:**

    ```bash
    git clone [https://github.com/leoch17/Job-Portal-Grupo-La-Mundial.git](https://github.com/leoch17/Job-Portal-Grupo-La-Mundial.git)
    cd Job-Portal-Grupo-La-Mundial
    ```

2.  **Instalar dependencias de PHP y JS:**

    ```bash
    composer install
    npm install
    ```

3.  **Configurar el entorno:**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Enlace de almacenamiento:**
    Si este portal de empleos permite subir archivos (como el **currículum de los candidatos** o **logos de empresas**), es indispensable agregar el comando para el link simbólico. Si el proyecto maneja archivos en la carpeta `storage`, añade esto después de generar la key:

    ```bash
    # Crear el enlace simbólico para archivos y documentos
    php artisan storage:link
    ```

5.  **Configuración de Base de Datos:**
    Asegúrate de que tu archivo `.env` apunte a tu servidor MySQL local (Puerto `3306`).

---

## 👤 Cuentas y Acceso Administrativo

El sistema utiliza `Seeders` y `Factories` para poblar la base de datos con una estructura funcional desde el primer momento.

### Acceso Inicial

Para cargar el usuario administrador y las vacantes de prueba, ejecuta el comando de migración con seed:

```bash
# Crear tablas y cargar datos (incluye el Admin)
php artisan migrate:fresh --seed
```

# Ubicación del código:

Puedes modificar el usuario administrador en database/seeders/DatabaseSeeder.php.

# Lógica de Roles:

El sistema distingue privilegios mediante el campo role: "user" para usuarios estándar y "admin" para acceso total al panel.

# Credenciales por defecto:

Usuario: admin@example.com
Contraseña: admin123

```

### 🛠️ Desarrollo y Compilación

Para que los cambios en el frontend y las peticiones de Axios sean visibles, debes mantener el compilador de activos en ejecución:

# Para desarrollo (vigila cambios en tiempo real)

- npm run dev

# Para producción (compila y optimiza)

- npm run build
```
