# Sistema de Gestión con Autenticación y Auditoría

Este proyecto es una aplicación web desarrollada en Laravel que permite la gestión de usuarios y productos, incorporando un sistema de autenticación seguro y un módulo de auditoría detallado.

## 🚀 Características Principales

*   **Autenticación y Seguridad**: Gestión de sesiones segura con **Laravel Jetstream** y roles de usuario.
*   **Gestión de Usuarios**: CRUD completo con asignación de roles.
*   **Gestión de Productos**: Administración de catálogo con imágenes y precios en formato COP.
*   **Auditoría del Sistema**: Historial automático de cambios (Creación, Edición, Eliminación) con detalle de valores.

## 🛠️ Tecnologías

*   Laravel 11/12
*   Livewire & Tailwind CSS / Materialize CSS
*   MySQL / SQLite

## ⚡ Pasos para Ejecutar

Sigue estos comandos en tu terminal para iniciar el proyecto:

1.  **Clonar el repositorio**:
    ```bash
    git clone https://github.com/Vanessa55-rgb/actividad-1-laravel.git
    cd actividad-1-laravel
    ```

2.  **Instalar dependencias y configurar entorno**:
    ```bash
    composer install
    npm install && npm run build
    cp .env.example .env
    php artisan key:generate
    ```

3.  **Iniciar servidor**:
    ```bash
    php artisan serve
    ```

## 🔑 Credenciales de Acceso

Puedes utilizar cualquiera de las siguientes cuentas para ingresar:

**Opción 1 (Administrador General):**
*   **Usuario**: `admin@example.com`
*   **Contraseña**: `password`

**Opción 2 (Usuario):**
*   **Usuario**: `vanessagomezlopez55@gmail.com`
*   **Contraseña**: `5423LEOn`

## 📖 Uso

Ingresa a `http://127.0.0.1:8000/dashboard` para acceder a los módulos de Usuarios, Productos y Auditoría.

---
License: [MIT](https://opensource.org/licenses/MIT)
