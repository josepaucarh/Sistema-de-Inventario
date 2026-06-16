#  Proyecto Laravel 12 - CRUD con Autenticación

Este proyecto es una aplicación web desarrollada con Laravel 12, que incluye autenticación básica y un CRUD completo de productos y categorías conectado a la base de datos.

---

##  Características

- Autenticación de usuarios con Laravel Breeze  
- CRUD completo de productos  
- Protección de rutas con middleware `auth`  
- Migraciones de base de datos  
- Interfaces Blade simples con layout base  
- Validación básica de formularios  

---

## Requisitos

Antes de instalar el proyecto asegúrate de tener:

- PHP >= 8.2  
- Composer  
- Node.js y npm  
- MySQL  

---

## Instalación

1. Clonar o descargar el proyecto  
2. Instalar dependencias de PHP:

composer install

## Instalar dependencias de frontend:
npm install
npm run dev

## Configuración del entorno
1. Copiar el archivo de entorno:
    cp .env.example .env
2. Generar la clave de la aplicación:
    php artisan key:generate
3. Configurar la base de datos en el archivo .env:
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=nombre_bd
    DB_USERNAME=root
    DB_PASSWORD=


## Migraciones
1. Ejecutar migraciones:
    php artisan migrate

## Ejecución del proyecto
1. Ejecución del proyecto
    php artisan serve
2. Abrir en el navegador:
    ejemplo(http://127.0.0.1:8000)

## Funcionalidad principal

Productos
Crear producto
Listar producto
Editar producto
Eliminar producto

## Usuario de prueba
Email: josepaucar.h@gmail.com  
Password: 12345678  