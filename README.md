# FacturaWeb — Sistema de facturación en PHP y MySQL

Sistema de facturación hecho desde cero: clientes, productos con control de stock y facturas con sus ítems, numeración automática (FAC-00001…) y vista imprimible.

## Stack

- **PHP 5.6** + PDO (sin framework)
- **MySQL 5.6**
- **Bootstrap 3.3** + Font Awesome 4 (CDN)
- **jQuery 1.11**
- **Docker** (opcional, para correrlo hoy)

## Estructura

```
├── app/
│   ├── config.php       # Configuración y credenciales (desde .env)
│   ├── db.php           # Conexión PDO
│   ├── env.php          # Carga del archivo .env
│   ├── helpers.php      # escape, formato de moneda, mensajes flash
│   └── models/          # User, Client, Product e Invoice
├── admin/
│   ├── index.php        # Front controller (login + páginas + acciones POST)
│   └── views/           # dashboard, clientes, productos, facturas
├── assets/              # CSS propio
├── facturacion.sql      # Dump de la base de datos (con datos de ejemplo)
└── docker/              # Dockerfile para correrlo hoy
```

## Configuración

```bash
cp .env.example .env
```

```env
DB_HOST=db
DB_NAME=facturaciondb
DB_USER=root
DB_PASS=
```

> Sin Docker usa `DB_HOST=127.0.0.1`. El dump `facturacion.sql` sí va en el repo.

## Correr con Docker

```bash
docker compose up -d --build
```

| Servicio   | URL                            |
|------------|--------------------------------|
| App        | http://localhost:8104/admin/   |
| phpMyAdmin | http://localhost:8105/         |
| MySQL      | localhost:3321                 |

## Acceso

- **Usuario:** `admin@factura.dev`
- **Contraseña:** `admin123`

## Funcionalidades

- Login con contraseñas hasheadas (`password_hash`)
- CRUD de clientes y productos
- Creación de facturas con varios ítems y descuento de stock en transacción
- Alerta de stock bajo en el dashboard
- Factura imprimible (navegador → imprimir)
