-- Usuario de aplicacion para Petabyte.
-- Cambio la contrasena antes de ejecutar este archivo y la copio tambien en
-- config/config.local.php. El usuario solo necesita permisos sobre la base
-- petabyte_tienda, nunca permisos de administrador del servidor.

CREATE USER IF NOT EXISTS 'petabyte_app'@'localhost'
  IDENTIFIED WITH mysql_native_password BY 'cambiar_esta_contrasena';

GRANT SELECT, INSERT, UPDATE, DELETE
  ON petabyte_tienda.*
  TO 'petabyte_app'@'localhost';

FLUSH PRIVILEGES;
