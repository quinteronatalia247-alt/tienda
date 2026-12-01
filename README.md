# TIENDA - Proyecto Backend

## Descripción del proyecto
Tienda es una aplicación web desarrollada con PHP y Laravel, que permite gestionar productos mediante operaciones CRUD (Crear, Leer, Actualizar y Eliminar).

## Tecnologías utilizadas
- PHP
- Laravel
- MySQL
- HTML
- CSS
- JavaScript
- Composer
- Git y GitHub

## Requisitos previos
- XAMPP.
- PHP.
- Composer.
- MySQL.
- Node.js y npm.

## Instalación del proyecto

Clonar el repositorio:

```bash
git clone https://github.com/quinteronatalia247-alt/tienda.git
```

Ingresar a la carpeta:

```bash
cd tienda
```

Instalar dependencias:

```bash
composer install
```

Crear el archivo de configuración:

```bash
copy .env.example .env
```

Generar la clave de Laravel:

```bash
php artisan key:generate
```

## Configuración de la base de datos

Crear una base de datos en phpMyAdmin y configurar el archivo `.env` con los datos correspondientes.

Ejemplo:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tienda_db
DB_USERNAME=root
DB_PASSWORD=
```

## Ejecución del proyecto

Ejecutar las migraciones:

```bash
php artisan migrate
```

Instalar dependencias de JavaScript:

```bash
npm install
```

Compilar los recursos:

```bash
npm run build
```

Iniciar el servidor:

```bash
php artisan serve
```

Abrir en el navegador:

http://127.0.0.1:8000

## Funcionalidades
- Registro de usuarios con nombre, correo y contraseña.
- Inicio y cierre de sesión.
- Protección del catálogo: solo una cuenta autenticada puede ver, registrar, editar y eliminar productos.
- Registro de productos.
- Visualización de productos.
- Actualización de productos.
- Eliminación de productos.

Las contraseñas se guardan cifradas y los formularios incluyen protección CSRF. El archivo `.env` no debe subirse al repositorio.

## Uso de la cuenta

1. Abre la aplicación.
2. Crea una cuenta en `/registro`.
3. Si ya tienes cuenta, entra en `/login`.
4. Después de iniciar sesión llegarás al listado de productos.
5. Usa **Cerrar sesión** para salir.

## Repositorio GitHub
https://github.com/quinteronatalia247-alt/tienda

## Autora
Natalia Quintero

Proyecto desarrollado con fines académicos.