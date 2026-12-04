# Registro de archivos — Animal Life 2.0

Convención: verde para aceptar/confirmar/activar/finalizar; rojo para rechazar/cancelar una cita/desactivar/anular/descartar; verde petróleo para guardar/registrar y navegar; gris para cancelar edición; estados también con texto. No utilizar el color como única señal. Confirmación antes de acciones rojas destructivas o de cambio de estado.

## Archivos originales reemplazados en la nueva carpeta
| Original | Ubicación v2 | Cambio |
|---|---|---|
| index.php | index.php | Web pública, ilustración, catálogo dinámico |
| login.php | login.php | Hash, validación, sesión regenerada, CSRF |
| logout.php | logout.php | Cierre mediante POST con CSRF |
| dashboard.php | dashboard.php | Indicadores, actividad, citas y menú por rol |
| usuarios.php | usuarios.php | Entrada al controlador de maestros; vínculo propietario, roles y estado |
| propietarios.php | propietarios.php | Entrada al controlador; DNI, validación y desactivación |
| mascotas.php | mascotas.php | Entrada al controlador; ficha, fotos y datos ampliados |
| solicitudes.php | solicitudes.php | Entrada al controlador; datos propios y aprobación/rechazo |
| citas.php | citas.php | Entrada al controlador; agenda, filtros, asignación y solapamiento |
| atenciones.php | atenciones.php | Entrada al controlador; diagnóstico, evaluación, costo y Memento |
| pagos.php | pagos.php | Entrada al controlador; pagos parciales, saldos y anulación |
| servicios.php | servicios.php | Catálogo público consultado desde SQL |
| conexion.php | config/conexion.php | Nueva BD, PDO, zona horaria |
| data.php | models/Datos.php y controllers/base.php | Consultas preparadas, sesiones, permisos, validación y CSRF |
| header.php | views/layouts/header.php | Encabezado público y menú lateral |
| footer.php | views/layouts/footer.php | Pie reutilizable |
| estilos.css | assets/css/estilos.css | Identidad verde, responsive, botones y estados |
| animal_life.sql | database/animal_life.sql | Esquema de 9 tablas, integridad, hashes y datos de prueba |

## Archivos nuevos
- `catalogo.php`: gestión del catálogo de servicios.
- `ficha_mascota.php`: ficha individual con historia clínica según rol.
- `foto.php`: entrega de fotos autenticada, con verificación de pertenencia.
- `reportes.php`: reportes de periodo y filtros por rol.
- `borrador.php`: almacenamiento del borrador clínico en la sesión.
- `controllers/maestros.php`, `solicitudes.php`, `citas.php`, `atenciones.php`, `pagos.php`, `ficha.php`: lógica de los módulos (estos nombres están dentro de controllers/).
- `controllers/base.php`: lógica común que reemplaza parte de data.php.
- `views/maestros.php`, `solicitudes.php`, `citas.php`, `atenciones.php`, `pagos.php`, `ficha.php`: vistas de los módulos (dentro de views/).
- `assets/js/app.js`: menú responsive, búsqueda, paginación y confirmaciones.
- `assets/js/memento.js`: recuperación de borradores.
- `.htaccess` en config, models, controllers, views, database y docs: restricción de acceso directo vía HTTP.
- `README.md`, `docs/CAMBIOS.md`, `docs/REQUERIMIENTOS.md`, `docs/PRUEBAS.md`: instalación, registro de cambios, alcance y pruebas.

Los archivos originales del proyecto no se alteraron. La versión v2 usa otra base. No copiar el SQL nuevo sobre la base anterior.
