# Instalación de Petabyte

Esta guía describe cómo instalar Petabyte en un entorno local con Apache, PHP y MySQL. El proyecto se probó con Apache 2.4, PHP 7.3.10 y MySQL 8.0.17, que forman parte de AppServ en el equipo de desarrollo.

## Requisitos

1. Apache 2.4 o superior.
2. PHP 7.3 o superior con PDO, pdo_mysql y mbstring.
3. MySQL 5.7 o superior, o MariaDB compatible.
4. Navegador moderno con JavaScript habilitado.
5. Permisos de escritura en `logs` y en `public/assets/img/perfil` para las cargas de imagen.

## Preparación de la base de datos

1. Abre la consola de MySQL como administrador.
2. Ejecuta el esquema desde la raíz del proyecto:

```bash
mysql -u root -p --default-character-set=utf8mb4 < database/esquema.sql
```

3. Carga los datos de ejemplo:

```bash
mysql -u root -p --default-character-set=utf8mb4 petabyte_tienda < database/datos.sql
```

4. Crea el usuario de aplicación. Abre `database/crear_usuario.example.sql`, cambia la contraseña y ejecuta el archivo:

```bash
mysql -u root -p < database/crear_usuario.example.sql
```

5. Comprueba que el usuario puede entrar y consultar la base:

```bash
mysql -u petabyte_app -p petabyte_tienda -e "SELECT COUNT(*) FROM productos;"
```

El resultado debe ser 100.

## Configuración de la aplicación

1. Copia `config/config.example.php` como `config/config.local.php`.
2. Ajusta los datos de conexión:

```php
return [
    'app' => [
        'debug' => false,
    ],
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'petabyte_tienda',
        'user' => 'petabyte_app',
        'pass' => 'la_contrasena_que_elegiste',
        'charset' => 'utf8mb4',
    ],
];
```

3. Si el proyecto se publica en una subcarpeta, ajusta `app.url_base` con la ruta correspondiente. Si se publica en la raíz del sitio, deja el valor vacío.
4. Mantén `debug` en falso para ocultar los errores al usuario. Si necesitas revisar un problema, actívalo de forma temporal y revisa también `logs/error.log`.

## Configuración de Apache

1. Copia la carpeta del proyecto en el servidor.
2. Configura el VirtualHost o el alias para que el docroot sea la carpeta `public`, no la raíz del proyecto.
3. Ejemplo de VirtualHost:

```apache
<VirtualHost *:80>
    ServerName petabyte.local
    DocumentRoot "C:/ruta/al/proyecto/Petabyte/public"
    <Directory "C:/ruta/al/proyecto/Petabyte/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

4. Reinicia Apache.
5. Abre `http://petabyte.local` en el navegador.

Si el docroot apunta a la raíz del proyecto, los archivos de configuración y la base de datos podrían quedar expuestos. Por eso el proyecto separa `public` del resto de las carpetas.

## Servidor integrado de PHP

Para una revisión rápida se puede usar el servidor integrado. Desde la raíz del proyecto ejecuta:

```bash
php -S 127.0.0.1:8080 -t public
```

Después abre `http://127.0.0.1:8080`.

## Primer acceso

1. Entra con el usuario `admin` y la contraseña `Petabyte2026!`.
2. Revisa el panel general y el catálogo.
3. Cambia la contraseña del administrador desde la sección de usuarios.
4. Cambia también la contraseña del usuario de prueba o elimina esa cuenta si no la necesitas.
5. Revisa que la zona horaria de PHP sea `America/Mexico_City` o la que corresponda a tu región.

## Permisos de archivos

En Windows basta con que el usuario de Apache pueda escribir en `logs` y en `public/assets/img/perfil`. En Linux se puede usar:

```bash
chmod -R 775 logs public/assets/img/perfil
chown -R www-data:www-data logs public/assets/img/perfil
```

Los archivos de configuración deben quedar fuera del docroot y no deben tener permisos de lectura para otros usuarios del servidor.

## Problemas frecuentes

1. Error de conexión PDO: revisa el host, el puerto, el nombre de la base y las credenciales de `config/config.local.php`.
2. Acentos incorrectos: importa los archivos SQL con `--default-character-set=utf8mb4` y confirma que la conexión use `utf8mb4`.
3. Error 404 al abrir una sección: verifica que el docroot sea `public` y que `mod_rewrite` no esté interfiriendo con las rutas.
4. La sesión se pierde: revisa que las cookies estén habilitadas y que la zona horaria y la ruta de la cookie sean correctas.
5. No se puede subir una imagen: confirma que el archivo sea JPG, PNG o WebP, que pese menos de 2 MB y que la carpeta de destino tenga permisos de escritura.
6. La página se ve sin estilos: confirma que `public/assets` exista y que la URL base sea correcta.
7. El panel no actualiza las gráficas: revisa la consola del navegador y confirma que Chart.js se cargue desde `public/assets/vendor/chartjs`.
8. Error 403 al entrar a usuarios: es el comportamiento esperado para el rol Usuario. Solo el Administrador puede administrar cuentas.

## Notas de seguridad

1. No publiques `config/config.local.php` en GitHub.
2. No uses las contraseñas de ejemplo en un entorno real.
3. Mantén `debug` en falso en producción.
4. Revisa `logs/error.log` de forma periódica.
5. Si el sitio usa HTTPS, las cookies de sesión se marcan como Secure de forma automática.
