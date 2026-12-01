# TIENDA - Proyecto Backend

## Descripción del proyecto

Tienda es una aplicación web desarrollada con PHP y Laravel que permite gestionar productos mediante operaciones CRUD (Crear, Leer, Actualizar y Eliminar). Además, incorpora un sistema de autenticación para registrar usuarios, iniciar sesión y proteger el acceso a las funcionalidades del sistema.

## Tecnologías utilizadas

- PHP
- Laravel 13
- MySQL
- HTML
- CSS
- JavaScript
- Bootstrap 5.3.3
- Composer
- Git y GitHub

## Requisitos previos

- XAMPP
- PHP 8.3 o superior
- Composer
- MySQL
- Node.js y npm

## Instalación del proyecto

**1. Clonar el repositorio:**

```bash
git clone https://github.com/quinteronatalia247-alt/tienda.git
```

**2. Ingresar a la carpeta:**

```bash
cd tienda
```

**3. Instalar las dependencias de PHP:**

```bash
composer install
```

**4. Crear el archivo de configuración:**

```bash
copy .env.example .env
```

**5. Generar la clave de Laravel:**

```bash
php artisan key:generate
```

## Configuración de la base de datos

Crear una base de datos en phpMyAdmin y configurar el archivo `.env` con los datos correspondientes.

Ejemplo de configuración:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tienda_db
DB_USERNAME=root
DB_PASSWORD=
```

Los valores deben ajustarse a la configuración de MySQL del equipo donde se instale el proyecto.

## Ejecución del proyecto

**1. Ejecutar las migraciones:**

```bash
php artisan migrate
```

**2. Instalar las dependencias de JavaScript:**

```bash
npm install
```

**3. Compilar los recursos:**

```bash
npm run build
```

**4. Iniciar el servidor local:**

```bash
php artisan serve
```

**5. Abrir la aplicación en el navegador:**

http://127.0.0.1:8000

## Funcionalidades

### Autenticación de usuarios

- Registro de usuarios mediante nombre, correo electrónico y contraseña.
- Inicio de sesión.
- Cierre de sesión.
- Validación de los datos ingresados.
- Protección de las rutas para usuarios autenticados.

### Gestión de productos (CRUD)

- Registro de productos.
- Visualización del catálogo.
- Actualización de productos.
- Eliminación de productos.

Las contraseñas se almacenan cifradas y los formularios cuentan con protección CSRF. El archivo `.env` contiene información de configuración y no debe publicarse en el repositorio.

## Uso de la aplicación

1. Abrir la aplicación en el navegador.
2. Seleccionar la opción de registro para crear una cuenta.
3. Si ya se tiene una cuenta, ingresar mediante la opción de inicio de sesión.
4. Después de autenticarse, se accede al listado de productos.
5. Desde el catálogo se pueden registrar, visualizar, editar y eliminar productos.
6. Para salir de la aplicación, utilizar la opción **Cerrar sesión**.

## Pruebas realizadas

Se ejecutaron 22 pruebas automatizadas con PHPUnit, todas aprobadas. También se realizaron pruebas manuales en el navegador para verificar el registro, el inicio y cierre de sesión, la protección de las rutas y el funcionamiento del CRUD.

## Repositorio GitHub

https://github.com/quinteronatalia247-alt/tienda

## Autor

Natalia Quintero

Proyecto desarrollado con fines académicos.