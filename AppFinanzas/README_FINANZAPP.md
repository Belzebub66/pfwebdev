# FinanzApp: guía rápida de instalación (Integrante 1)

Este documento explica cómo levantar el proyecto en la computadora de cada integrante.

## Requisitos
- PHP 8.3 o superior (Laravel 13 no corre con PHP 8.2). Verificar con `php -v`.
- Composer, Node.js y Docker Desktop.

## Pasos
1. Clonar el repositorio y entrar a la carpeta `AppFinanzas`.
2. Levantar MariaDB (queda en el puerto 3306, base `finanzas`, usuario `root` sin contraseña):
   ```
   docker compose up -d
   ```
   Si ya tienes XAMPP/MySQL usando el puerto 3306, apágalo antes o cambia el puerto en `docker-compose.yml` y en `.env`.
3. Instalar dependencias y preparar el entorno:
   ```
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
4. Crear las tablas:
   ```
   php artisan migrate
   ```
5. Arrancar el servidor y abrir http://127.0.0.1:8000
   ```
   php artisan serve
   ```
6. Pruebas automáticas:
   ```
   php artisan test
   ```

## Qué trae esta parte
- Login, registro y cierre de sesión (por correo), con protección de rutas.
- Perfil: datos personales, cambio de contraseña y moneda (MXN o USD).
- Inicio con el balance del mes y los últimos movimientos.
- Reportes: resumen mensual, gráfica de pastel por categoría y gráfica de líneas de 6 meses.

## Presupuestos y metas
- **Presupuestos** (`/presupuestos`): define un límite mensual por categoría de gasto, consulta otros meses y compara el gasto del usuario con su límite. La barra es verde por debajo de 70%, amarilla desde 70% y roja desde 90%.
- **Metas** (`/metas`): define nombre, monto objetivo y fecha límite; registra abonos y consulta el capital acumulado y el porcentaje de avance.
- Las tablas `presupuestos`, `metas` y `abonos_metas` se crean con `php artisan migrate`. Cada presupuesto es único por usuario, categoría y mes; los abonos se eliminan al borrar la meta.
- Ambos módulos ya están dentro del grupo `auth` y usan las rutas protegidas por `NoCache`. El menú muestra sus enlaces cuando existen las rutas `presupuestos.index` y `metas.index`.
- `php artisan db:seed` también carga un presupuesto y una meta de demostración para `demo@finanzapp.test`.

## Integración de transacciones y reportes
- Las rutas de cada módulo deben permanecer dentro del grupo autenticado de `routes/web.php`.
- Reportes e Inicio leen la tabla `transacciones` con estas columnas: `user_id`, `categoria_id`,
  `tipo` (`ingreso` o `gasto`), `monto`, `fecha_hora`, `descripcion`; y la tabla `categorias` con `nombre`.
- Siempre consulten desde el usuario autenticado (`$request->user()`) para que nadie vea datos ajenos.
- Reportes e Inicio leen la tabla `transacciones` con estas columnas: `user_id`, `categoria_id`,
  `tipo` (`ingreso` o `gasto`), `monto`, `fecha_hora`, `descripcion`; y la tabla `categorias` con `nombre`.
  Si usan otros nombres, avisen para ajustar `app/Services/ResumenFinanciero.php`.
- Siempre consulten desde el usuario autenticado (`$request->user()`) para que nadie vea datos ajenos.

## Transacciones y estado de cuenta
- **Transacciones** (`/transacciones`): alta, edición y baja de ingresos y gastos, con filtros por fecha, tipo y categoría y paginación.
  Cada usuario solo ve y modifica lo suyo (`TransaccionPolicy`: otro usuario recibe 403).
- **Estado de cuenta** (`/estado-de-cuenta`): saldo inicial, abonos (ingresos), cargos (gastos), saldo corrido y saldo final del periodo.
  Se puede imprimir y descargar en CSV.
- Tablas: `categorias` (`nombre`, `tipo`) y `transacciones` (`user_id`, `categoria_id`, `tipo`, `monto`, `fecha_hora`, `descripcion`).
- Datos de demostración: `php artisan db:seed` crea las categorías y el usuario
  `demo@finanzapp.test` / `demo12345` con seis meses de movimientos.
