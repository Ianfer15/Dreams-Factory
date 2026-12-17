# After School Dreams Factory

Sitio web para una guardería / centro After School. Interfaz en HTML, CSS y JavaScript; base de datos MySQL y API inicial en PHP.

## Estructura
- `index.html`: inicio público.
- `css/styles.css`: estilos compartidos y responsive.
- `js/`: navegación, autenticación y portal.
- `pages/`: servicios, nosotros, contacto, login, registro y portal.
- `backend/config/database.php`: conexión PDO a MySQL.
- `backend/api/auth.php`: registro, inicio/cierre de sesión y consulta de sesión.
- `database/schema.sql`: tablas y relaciones iniciales.

## Base de datos local
1. Crear una base MySQL e importar `database/schema.sql` desde phpMyAdmin o consola.
2. Configurar las variables de entorno `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` en el servidor PHP.
3. Ejecutar el proyecto mediante Apache/PHP (por ejemplo XAMPP), no abriendo los PHP como archivos locales.
4. Abrir `index.html` desde el servidor local.

## Roles
- `guardian`: acudiente; puede registrarse desde el formulario público.
- `staff`: personal; debe ser creado por un administrador.
- `admin`: administrador; debe ser creado de forma controlada.

## Módulos previstos
Gestión de niños, matrículas, asistencia, actividades, pagos, comunicados, usuarios y consultas de contacto.

## Importante antes de producción
Esta es una base inicial, no un sistema listo para operar con datos reales de menores. Faltan controles de autorización por rol para cada módulo, protección CSRF, límites de intentos de acceso, recuperación de contraseña, auditoría, políticas de privacidad y pruebas de seguridad. No cargar datos reales hasta completar esas medidas. Los montos de servicios están inicializados en cero para que la administración defina las tarifas reales.
