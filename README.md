# Prueba Técnica — Super de Alimentos

Este proyecto corresponde a la solución de la prueba técnica solicitada por la empresa Super de Alimentos. Fue desarrollado utilizando Laravel 12 como backend y Vue 3 como frontend, integrados mediante Inertia.js.

## Tecnologías utilizadas

- Laravel 12.21.0  
- PHP 8.2.12  
- Vue.js 3  
- Inertia.js  
- Node.js v21.7.1  
- NPM 10.7.0  
- Composer 2.8.6  
- XAMPP (servidor local)

## Instrucciones para ejecutar el proyecto

1. Clonar el repositorio:

   ```
   git clone https://github.com/antonsterling/prueba-super.git
   cd prueba-super
   ```

2. Instalar dependencias del backend (Laravel):

   ```
   composer install
   ```

3. Instalar dependencias del frontend (Vue):

   ```
   npm install
   ```

4. Copiar el archivo de entorno y configurarlo:

   ```
   cp .env.example .env
   ```

   Luego editar el archivo `.env` con los siguientes valores de base de datos:

   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=super_alimentos
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Asegúrate de tener XAMPP ejecutando Apache y MySQL.

5. Generar la clave de la aplicación:

   ```
   php artisan key:generate
   ```

6. Ejecutar las migraciones para crear la tabla de tareas:

   ```
   php artisan migrate
   ```

7. Levantar el servidor de desarrollo (dos terminales):

   Laravel:

   ```
   php artisan serve
   ```

   Vue:

   ```
   npm run dev
   ```

## Acceso y autenticación

El sistema utiliza el sistema de autenticación predeterminado de Laravel.  
Para ingresar:

1. Accede a `/register` y crea un nuevo usuario.
2. Una vez registrado, serás redirigido automáticamente al Dashboard.

## Funcionalidad desarrollada

En el Dashboard se encuentra la implementación de la prueba técnica:

- Formulario para crear tareas
- Almacenamiento en base de datos
- Visualización de tareas registradas (No lo alcance a realizar)

Campos de la tabla `tareas`:

- `id`
- `titulo`
- `descripcion`
- `estado`
- `asignado_a`

## Rutas principales

```
Route::get('/tareas', [TareaController::class, 'index']);
Route::post('/tareas', [TareaController::class, 'store']);
Route::get('/tareas/{id}', [TareaController::class, 'show']);
Route::put('/tareas/{id}', [TareaController::class, 'update']);
Route::delete('/tareas/{id}', [TareaController::class, 'destroy']);
```

## Contacto

Desarrollado por **Jose Antonio Sterling Sanchez**  
📧 antossterling@gmail.com  
🔗 https://github.com/antonsterling