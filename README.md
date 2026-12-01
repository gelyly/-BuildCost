# BuildCost ERP

BuildCost ERP es una aplicación web desarrollada con Laravel para la gestión de proyectos y presupuestos de construcción.

## Requisitos

Antes de instalar el proyecto necesitas tener:

- PHP 8.3 o superior
- Composer
- Node.js y npm
- SQLite

Para comprobar las herramientas instaladas:

```powershell
php -v
composer -V
node -v
npm -v
```

## Descargar el proyecto

### Opción 1: Descargar desde GitHub

1. Abre <https://github.com/gelyly/-BuildCost>.
2. Haz clic en **Code**.
3. Selecciona **Download ZIP**.
4. Extrae el archivo ZIP en una carpeta de tu equipo.
5. Abre esa carpeta desde una terminal.

### Opción 2: Clonar con Git

```powershell
git clone https://github.com/gelyly/-BuildCost.git
cd -BuildCost
```

## Instalación

Desde la carpeta raíz del proyecto, ejecuta:

```powershell
composer run setup
```

Este comando instala las dependencias de PHP, crea el archivo `.env`, genera la clave de aplicación, ejecuta las migraciones de la base de datos y prepara los archivos del frontend.

Si prefieres realizar la instalación paso a paso:

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
```

## Ejecutar el proyecto

Inicia Laravel y Vite en dos terminales diferentes.

Terminal 1:

```powershell
php artisan serve
```

Terminal 2:

```powershell
npm run dev
```

Abre en el navegador:

<http://127.0.0.1:8000>

También puedes iniciar el entorno de desarrollo con Laravel y detenerlo con `Ctrl+C`:

```powershell
composer run dev
```

## Base de datos

El proyecto usa SQLite de forma predeterminada.

El archivo de base de datos se encuentra en:

```text
database/database.sqlite
```

Si necesitas recrear las tablas:

```powershell
php artisan migrate:fresh
```

> `migrate:fresh` elimina los datos existentes. Úsalo únicamente en un entorno local o de pruebas.

Para cargar los datos de prueba definidos por el proyecto:

```powershell
php artisan db:seed
```

## Comandos útiles

```powershell
# Ejecutar las pruebas
php artisan test

# Crear almacenamiento público
php artisan storage:link

# Limpiar la caché de configuración
php artisan config:clear

# Compilar los archivos del frontend
npm run build
```

## Solución de problemas

### `php` no se reconoce

Instala PHP 8.3 o superior y agrega la ruta del ejecutable `php.exe` a la variable `PATH` del sistema.

### `composer` no se reconoce

Instala Composer desde <https://getcomposer.org/> y reinicia la terminal.

### Error de clave de aplicación

Genera una nueva clave ejecutando:

```powershell
php artisan key:generate
```

### La página no carga los estilos

Ejecuta Vite en una terminal adicional:

```powershell
npm run dev
```
