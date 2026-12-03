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

## Para Integrante 2 y 3
- Agreguen sus rutas dentro del grupo `auth` de `routes/web.php` (hay comentarios con el lugar).
- Los enlaces del menú (Transacciones, Presupuestos, Metas) aparecen solos cuando existan las rutas
  `transacciones.index`, `presupuestos.index` y `metas.index`.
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
- Si Integrante 2 sube su propia versión de estas tablas, conservar una sola migración por tabla
  (borrar la duplicada) y revisar que `tipo` use los textos `ingreso` y `gasto`.
