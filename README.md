# Almacen - 2026-ii

Proyecto de ejemplo para el curso Desarrollo de Software I (UAC, Filial Quillabamba).

## Requisitos

Verifica que tengas todo instalado antes de empezar:

| Herramienta | Versión | Comando de verificación |
|---|---|---|
| PHP | 8.4 (obligatorio) | `php -v` |
| Composer | 2.x | `composer -V` |
| MySQL o MariaDB | 8.x / 10.x | `mysql --version` |
| Node.js y npm | 20 o superior | `node -v` y `npm -v` |
| Git | cualquiera | `git --version` |

## Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/RedyDelgado/almacen.git
cd example-ap
```

### 2. Instalar dependencias de PHP

```bash
composer install
```

### 3. Crear el archivo de entorno

Windows (CMD):

```cmd
copy .env.example .env
```

### 4. Generar la clave de la aplicación

```bash
php artisan key:generate
```

### 5. Crear la base de datos

Entra a MySQL y crea la base de datos vacía:

```sql
CREATE DATABASE db_almacen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Configurar el archivo `.env`

Edita estas líneas con tus datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_almacen
DB_USERNAME=root
DB_PASSWORD=
```

El nombre de `DB_DATABASE` debe ser igual al de la base creada en el paso 5.

### 7. Ejecutar migraciones y datos iniciales

```bash
php artisan migrate --seed
```
### 8. Instalar Vite

```bash
npm install tailwindcss @tailwindcss/vite
```

```bash
npm run dev
```

### 9. Iniciar el servidor

```bash
php artisan serve
```

Abre http://127.0.0.1:8000 en el navegador.

## Errores frecuentes

| Error | Causa | Solución |
|---|---|---|
| `Your PHP version does not satisfy that requirement` | PHP distinto de 8.4 | Instalar PHP 8.4 y verificar con `php -v` |
| `could not find driver` | Falta `pdo_mysql` | Activar la extensión en `php.ini` o instalar `php8.4-mysql` |
| `No application encryption key has been specified` | No se generó la clave | Ejecutar `php artisan key:generate` |
| `SQLSTATE[HY000] [1049] Unknown database` | La base de datos no existe | Crearla (paso 5) y revisar `DB_DATABASE` |
| `SQLSTATE[HY000] [1045] Access denied` | Usuario o contraseña incorrectos | Corregir `DB_USERNAME` y `DB_PASSWORD` en `.env` |
| `Vite manifest not found` | Frontend sin compilar | Ejecutar `npm install` y `npm run build` |
| `Class not found` o cambios que no se reflejan | Caché desactualizada | `composer dump-autoload` y `php artisan optimize:clear` |
| Error de permisos en `storage` o `bootstrap/cache` (Linux) | Permisos de escritura | `chmod -R 775 storage bootstrap/cache` |

## Actualizar el proyecto

Si el docente publica cambios:

```bash
git pull
composer install
php artisan migrate
npm install
npm run build
php artisan optimize:clear
```
## Listado de productos (Tarea 02)

El listado de `/productos` es un componente Livewire con paginación de 10 en 10, búsqueda por nombre o código, filtro por categoría y filtro por almacén. Todos los filtros se combinan entre sí y se guardan en la URL (`?q=`, `categoria=`, `almacen=`, `stock=`, `page=`), así que al recargar la página o compartir el enlace se mantiene el mismo resultado.

### Filtro propio: rango de stock

Agregué un desplegable que filtra los productos por su cantidad en stock en cuatro rangos: **Agotado** (0), **Bajo** (1 a 50), **Medio** (51 a 100) y **Alto** (más de 100). Si además se elige un almacén, el rango se revisa solo en ese almacén. Lo elegí porque en un almacén permite ver rápidamente qué productos se agotaron y deben reponerse, cuáles están por agotarse y cuáles tienen exceso de inventario. Cada rango se muestra con un color distinto (rojo, naranja, amarillo y verde). Técnicamente usa `whereHas('cantidad', ...)` con `whereBetween('stock', [mínimo, máximo])` sobre la tabla `stock__almacen`.
## Formularios con validación (Tarea 03)

El formulario de productos (`productos-form`) está junto al listado en `/productos` y sirve para registrar y editar. Valida en tiempo real al salir de cada campo, muestra los mensajes en español y usa las mismas reglas que `StoreProductoRequest`, de modo que el formulario y el API rechazan los mismos datos.

| Dato inválido | Antes | Ahora | Regla que lo impide |
|---|---|---|---|
| Precio `-5` | Se guardaba con precio negativo | "El precio debe ser mayor que cero." | `gt:0` |
| Código `HER-0001` (repetido) | Error de base de datos (500) | "Ya existe un producto con ese código." | `unique:productos,codigo` (con `ignore($id)` al editar) |
| Nombre de 150 letras | Error de base de datos: la columna mide 100 | "El nombre admite como máximo 100 caracteres." | `max:100` |
### Formulario de proveedores

En `/proveedores` está el listado de proveedores (búsqueda por nombre o RUC y paginación) junto al formulario `proveedores-form` para registrar y editar. Usa el mismo patrón que productos y las mismas reglas que `StoreProveedorRequest` (API en `/api/proveedores`).

| Dato inválido | Antes | Ahora | Regla que lo impide |
|---|---|---|---|
| RUC `123` (incompleto) | No existía validación de proveedores | "El RUC debe tener exactamente 11 dígitos." | `digits:11` |
| RUC `30100000001` | No existía validación de proveedores | "El RUC debe empezar con 10, 15, 17 o 20." | `regex:/^(10\|15\|17\|20)\d{9}$/` |
| RUC repetido `20100000001` | Se habría guardado duplicado o roto la BD | "Ya existe un proveedor con ese RUC." | `unique:proveedores,ruc` (con `ignore($id)` al editar) |
## Autenticación y rutas protegidas (Tarea 07)

Login con Livewire (`login-form`) usando `Auth::attempt()`, contraseñas guardadas con hash bcrypt (cast `'hashed'` del modelo User), `session()->regenerate()` al entrar contra la fijación de sesión, límite de 5 intentos fallidos por correo con `RateLimiter` (bloqueo de 60 segundos) y cierre de sesión por POST con `@csrf` (`logout`, `invalidate`, `regenerateToken`). Usuario de prueba: `admin@almacen.pe`.

| Método | URI | Nombre | Middleware | ¿Protegida? |
|---|---|---|---|---|
| GET | /login | login | web, guest | Pública (solo sin sesión) |
| GET | /productos | productos.index | web, auth | ✅ Sí |
| GET | /proveedores | proveedores.index | web, auth | ✅ Sí |
| POST | /logout | logout | web, auth | ✅ Sí |
| GET/POST | /api/productos | api.productos.* | api | ❌ No (API sin token, pendiente) |
| GET/POST | /api/proveedores | api.proveedores.* | api | ❌ No (API sin token, pendiente) |
| GET | /up | — | — | Pública (chequeo de salud de Laravel) |

Prueba sin sesión: `/productos` y `/proveedores` redirigen a `/login`; ninguna página del panel queda expuesta.

## Autorización por roles (Tarea 08)

Campo `rol` en `users` (migración `agregar_rol_a_users_table`, valor por defecto `almacenero`) y `UsuarioSeeder` con dos usuarios: `admin@almacen.test` (admin) y `almacenero@almacen.test` (almacenero), clave `password`. Las reglas están en un solo lugar, `AppServiceProvider`, con los Gates `es-admin` y `registrar-movimiento`. Cada acción restringida tiene `Gate::authorize()` al inicio del método (la barrera real, responde 403) y `@can` en la vista (solo oculta el botón o el formulario).

| Acción | admin | almacenero | Dónde se aplica |
|---|---|---|---|
| Ver el listado de productos y proveedores | Sí | Sí | Ruta con middleware `auth` |
| Registrar entrada o salida de stock | Sí | Sí | `Gate::authorize('registrar-movimiento')` en `guardar()` de `movimiento-registrar`; `@can('registrar-movimiento')` en `pages/movimientos/⚡registrar` |
| Crear o editar productos | Sí | No: 403 | `Gate::authorize('es-admin')` en `guardar()` y `editar()` de `productos-form`; `@can` en la página y en el botón Editar |
| Eliminar productos | Sí | No: 403 | `Gate::authorize('es-admin')` en `eliminar()` de `productos-index`; `@can` en el botón Eliminar |
| Ver kardex | Sí | Sí | Página `/movimientos/registrar` (componente `producto-kardex`), dentro del middleware `auth` |

**Prueba de intrusión:** con `almacenero@almacen.test`, desde la consola del navegador `Livewire.getByName('productos-index')[0].eliminar(1)` → respuesta **403** en `livewire/update` y el producto sigue existiendo.
## Movimientos y kardex

En `/movimientos/registrar` se registran entradas y salidas (`movimiento-registrar`) y se consulta el kardex por producto y almacén (`producto-kardex`). La regla "no hay salida sin stock" vive en un solo lugar, `app/Services/MovimientoStockService.php`: usa una transacción con `lockForUpdate()`, suma o resta en `stock__almacen` y guarda el movimiento con el usuario que lo hizo. Si la salida supera el stock lanza `StockInsuficienteException` y el formulario muestra "Stock insuficiente: solo hay X unidades." junto a la cantidad. El kardex muestra el saldo acumulado y, para comparar, el stock real de `stock__almacen` (con los datos importados pueden no coincidir, porque el `.sql` trae stock inicial sin su movimiento de entrada).

| Crear o editar proveedores | Sí | No: 403 | `Gate::authorize('gestionar-proveedores')` en `guardar()` y `editar()` de `proveedores-form`; `@can` en la página y en el botón Editar |

| Acción | admin | almacenero | Dónde se aplica |
|---|---|---|---|
| Ver el listado de productos y proveedores | Sí | Sí | Rutas con middleware `auth` |
| Registrar entrada o salida de stock | Sí | Sí | Gate `registrar-movimiento`: `Gate::authorize` en `guardar()` de `movimiento-registrar`; `@can` en `pages/movimientos/⚡registrar` |
| Ver kardex | Sí | Sí | Página `/movimientos/registrar` (`producto-kardex`), middleware `auth` |
| Crear o editar productos | Sí | No: 403 | Gate `editar-productos`: `Gate::authorize` en `guardar()` y `editar()` de `productos-form`; `@can` en la página y en el botón Editar |
| Eliminar productos | Sí | No: 403 | Gate `eliminar-productos`: `Gate::authorize` en `eliminar()` de `productos-index`; `@can` en el botón Eliminar |
| Crear o editar proveedores | Sí | No: 403 | Gate `gestionar-proveedores`: `Gate::authorize` en `guardar()` y `editar()` de `proveedores-form`; `@can` en la página y en el botón Editar |
## Autorización por roles (Tarea 08)

Campo `rol` en `users` (migración `agregar_rol_a_users_table`, valor por defecto `almacenero`) y `UsuarioSeeder` con dos usuarios: `admin@almacen.test` (admin) y `almacenero@almacen.test` (almacenero), clave `password`. Las reglas están en un solo lugar, `AppServiceProvider`, con un Gate por acción: `es-admin`, `registrar-movimiento`, `editar-productos`, `eliminar-productos` y `gestionar-proveedores`. Cada acción restringida tiene `Gate::authorize()` al inicio del método (la barrera real, responde 403) y `@can` en la vista (solo oculta el botón o el formulario).

| Acción | admin | almacenero | Dónde se aplica |
|---|---|---|---|
| Ver el listado de productos y proveedores | Sí | Sí | Rutas con middleware `auth` |
| Registrar entrada o salida de stock | Sí | Sí | Gate `registrar-movimiento`: `Gate::authorize` en `guardar()` de `movimiento-registrar`; `@can` en `pages/movimientos/⚡registrar` |
| Ver kardex | Sí | Sí | Página `/movimientos/registrar` (`producto-kardex`), middleware `auth` |
| Crear o editar productos | Sí | No: 403 | Gate `editar-productos`: `Gate::authorize` en `guardar()` y `editar()` de `productos-form`; `@can` en la página y en el botón Editar |
| Eliminar productos | Sí | No: 403 | Gate `eliminar-productos`: `Gate::authorize` en `eliminar()` de `productos-index`; `@can` en el botón Eliminar |
| Crear o editar proveedores | Sí | No: 403 | Gate `gestionar-proveedores`: `Gate::authorize` en `guardar()` y `editar()` de `proveedores-form`; `@can` en la página y en el botón Editar |

**Prueba de intrusión:** con `almacenero@almacen.test`, desde la consola del navegador `Livewire.getByName('productos-index')[0].eliminar(1)` → respuesta **403** en `livewire/update` y el producto sigue existiendo.

## Movimientos y kardex

En `/movimientos/registrar` se registran entradas y salidas (`movimiento-registrar`) y se consulta el kardex por producto y almacén (`producto-kardex`). La regla "no hay salida sin stock" vive en un solo lugar, `app/Services/MovimientoStockService.php`: usa una transacción con `lockForUpdate()`, suma o resta en `stock__almacen` y guarda el movimiento con el usuario que lo hizo. Si la salida supera el stock lanza `StockInsuficienteException` y el formulario muestra "Stock insuficiente: solo hay X unidades." junto a la cantidad. El kardex muestra el saldo acumulado y, para comparar, el stock real de `stock__almacen` (con los datos importados pueden no coincidir, porque el `.sql` trae stock inicial sin su movimiento de entrada).