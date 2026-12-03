# BookManager – Sistema de Gestión de Librería

CRUD en **PHP 8 orientado a objetos + PDO + MySQL** con interfaz tipo dashboard en **Bootstrap 5** (estilo SB Admin 2).
Gestiona el inventario de libros (`titulos`) y la red de distribución (`tiendas`).

## Estructura

```
bookmanager/
├── assets/            css/dashboard.css, js/dashboard.js
├── config/
│   └── database.php   Clase Database (conexión PDO)
├── database/
│   └── dblibreria.sql Script con publicadores, tiendas y titulos
├── includes/
│   ├── init.php       Sesión + conexión + carga de modelos + helpers
│   ├── header.php     <head>, sidebar y topbar
│   ├── footer.php     Cierre de HTML y scripts
│   └── errores.php    Bloque de errores de validación
├── models/
│   ├── Tienda.php     CRUD de tiendas
│   └── Titulo.php     CRUD de títulos + getPublicadores()
├── views/
│   ├── tiendas/       index, crear, editar, eliminar (+ _form)
│   └── titulos/       index, crear, editar, eliminar (+ _form)
└── index.php          Dashboard de inicio
```

## Ejecutar en local (XAMPP)

1. Copia la carpeta del proyecto a `C:\xampp\htdocs\bookmanager`.
2. Inicia **Apache** y **MySQL** desde el panel de XAMPP.
3. Abre `http://localhost/phpmyadmin` → **Importar** → `database/dblibreria.sql`.
4. Visita `http://localhost/bookmanager`.

Las credenciales locales están en `config/database.php` (`root` sin contraseña).

## Arquitectura POO

| Capa | Responsabilidad |
|---|---|
| `Database` | Propiedades privadas con host/db/usuario/clave; `getConnection()` devuelve un único `PDO` con excepciones activadas y `EMULATE_PREPARES = false`. |
| `Tienda`, `Titulo` (modelos) | Reciben el `PDO` en el constructor (inyección de dependencias). Propiedades privadas por columna, `setDatos()` privado, `validar()` con reglas de negocio y métodos `getAll`, `getById`, `create`, `update`, `delete`, `count`. **Todas** las consultas usan `prepare()` + parámetros con nombre. |
| Vistas (`views/...`) | Hacen de controlador ligero: instancian el modelo, procesan el `POST`, redirigen con `header('Location: index.php')` y pintan la tabla/formulario. |
| `includes/` | Plantilla compartida (sidebar con Inicio / Tiendas / Títulos) y mensajes flash por sesión. |

**Validaciones:** nombre de tienda obligatorio, código postal de 5 dígitos, estado de 2 letras, ID de título con formato `AA0000`, precio/avance/ventas no negativos, editorial existente, fecha válida.
**Seguridad:** sentencias preparadas en todo el SQL, salida escapada con `htmlspecialchars` (`e()`), el borrado solo se ejecuta por `POST` tras confirmar.

## Despliegue en InfinityFree

1. Crea la cuenta y un sitio con subdominio (ej. `milibreria.rf.gd`).
2. Panel → **MySQL Databases** → crea la base y anota *Host, DB name, Username, Password*.
3. Abre **phpMyAdmin**, selecciona la base, y en **Importar** sube `database/dblibreria.sql`
   (antes borra las líneas `CREATE DATABASE` y `USE dblibreria;`).
4. Edita `config/database.php` con los datos remotos:
   ```php
   private string $host     = 'sqlXXX.infinityfree.com';
   private string $dbname   = 'if0_XXXXXXXX_dblibreria';
   private string $user     = 'if0_XXXXXXXX';
   private string $password = 'tu_contraseña';
   ```
5. **Online File Manager** (o FileZilla) → `htdocs/` → sube `assets, config, includes, models, views, index.php`.
6. Visita la URL y crea una tienda y un título para comprobar la escritura remota.
