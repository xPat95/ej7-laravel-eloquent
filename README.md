# Ejercicio 7 - Laravel y Eloquent

Este proyecto modela una tienda online usando Laravel, migraciones, modelos Eloquent, relaciones entre entidades, consultas Eloquent y seeders para poblar la base de datos.

## Dominio elegido

Tienda online / e-commerce.

## Requisitos cumplidos

- Mínimo 10 tablas.
- Una migración por tabla, con métodos `up()` y `down()`.
- Un modelo Eloquent por tabla.
- Uso de `$fillable` y `$casts` en los modelos.
- Mínimo 5 relaciones entre modelos.
- Mínimo 5 consultas Eloquent en un comando Artisan.
- Consulta con Eager Loading para evitar el problema N+1.
- `DatabaseSeeder` con más de 10,000 registros coherentes con el dominio.

## Tablas principales

| Tabla | Propósito |
| --- | --- |
| users | Clientes del sistema |
| categories | Categorías de productos |
| products | Productos disponibles en la tienda |
| orders | Órdenes realizadas por usuarios |
| order_items | Detalles o líneas de cada orden |
| payments | Pagos asociados a órdenes |
| addresses | Direcciones de envío de usuarios |
| reviews | Reseñas de usuarios sobre productos |
| suppliers | Proveedores de productos |
| product_supplier | Tabla pivote entre productos y proveedores |

## Relaciones principales

- Un usuario tiene muchas órdenes y una orden pertenece a un usuario.
- Un usuario tiene muchas direcciones y una dirección pertenece a un usuario.
- Una categoría tiene muchos productos y un producto pertenece a una categoría.
- Una orden tiene muchos detalles y un detalle pertenece a una orden.
- Un producto tiene muchos detalles de orden y un detalle pertenece a un producto.
- Una orden tiene un pago y un pago pertenece a una orden.
- Un usuario tiene muchas reseñas y una reseña pertenece a un usuario.
- Un producto tiene muchas reseñas y una reseña pertenece a un producto.
- Un producto pertenece a muchos proveedores y un proveedor pertenece a muchos productos.

## Instalación y ejecución

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configura la base de datos en `.env` y luego ejecuta:

```bash
php artisan migrate:fresh --seed
php artisan demo:eloquent
```

## Configuración del .env

Debes configurar estas variables según tu motor de base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ej7_laravel_eloquent
DB_USERNAME=root
DB_PASSWORD=
```

## Comandos importantes

- `php artisan migrate:fresh --seed`: recrea todas las tablas y ejecuta el seeder con más de 10,000 registros.
- `php artisan demo:eloquent`: ejecuta consultas Eloquent que demuestran relaciones, filtros, ordenamientos y Eager Loading.

## Consultas Eloquent incluidas

1. Lista productos activos con su categoría, filtrados por precio y ordenados de mayor a menor.
2. Lista usuarios con sus órdenes usando Eager Loading.
3. Obtiene órdenes completadas con sus items y productos relacionados usando `with()`.
4. Obtiene productos con promedio de reviews mayor o igual a un valor definido.
5. Obtiene proveedores con sus productos ordenados por nombre.
6. Obtiene usuarios que tienen más de cierta cantidad de órdenes.

## Nota sobre Eager Loading

Se usa `with()` para cargar relaciones de forma anticipada y evitar el problema N+1, especialmente cuando se consultan varias órdenes y luego se accede a los productos de cada item.

