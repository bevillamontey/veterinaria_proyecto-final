# Requerimientos propuestos para el informe — Animal Life 2.0

Borrador actualizado para validar después de probar el sistema. Conserva los códigos RF01–RF18 del informe y agrega los que justifican el nuevo alcance. No se afirma cumplimiento probado. RF29 (auditoría) queda fuera del alcance actual. Eliminar del informe las afirmaciones de recordatorios automáticos de vacunas/citas si no se implementan.

## Funcionales
| Código | Requerimiento |
|---|---|
| RF01 | Consultar públicamente el catálogo de servicios activos, precios referenciales y duración. |
| RF02 | El veterinario podrá consultar antecedentes de una mascota antes de registrar la atención. |
| RF03 | Los usuarios activos podrán autenticarse mediante correo y contraseña. |
| RF04 | El veterinario podrá consultar las mascotas registradas. |
| RF05 | El veterinario podrá consultar el historial clínico individual y cronológico. |
| RF06 | El veterinario podrá registrar una atención de una cita confirmada asignada a su cuenta. |
| RF07 | Registrar motivo, diagnóstico, tratamiento, observaciones, peso y temperatura cuando corresponda, y costo acordado. |
| RF08 | Recepción podrá registrar y consultar pagos de atenciones, incluyendo pagos parciales y anulación con motivo. |
| RF09 | Recepción podrá aprobar o rechazar solicitudes y programar citas a partir de solicitudes aceptadas. |
| RF10 | Recepción podrá registrar, modificar y consultar citas con servicio, veterinario, fecha, hora y duración. |
| RF11 | Recepción podrá confirmar o cancelar citas; al registrar atención, el sistema cambiará la cita a Atendida. |
| RF12 | Recepción podrá registrar, editar y consultar propietarios. |
| RF13 | Recepción podrá registrar, editar y consultar mascotas, con datos ampliados y foto opcional. |
| RF14 | El propietario podrá registrar solicitudes de atención de sus propias mascotas. |
| RF15 | El propietario podrá seleccionar mascota y servicio, indicar motivo y fecha preferida opcional. |
| RF16 | Administrador podrá registrar, editar, activar y desactivar cuentas. |
| RF17 | Administrador podrá asignar roles a los usuarios. |
| RF18 | El propietario podrá consultar exclusivamente sus mascotas, solicitudes y citas; no el historial clínico interno. |
| RF19 | Administrador podrá crear, modificar y desactivar servicios. |
| RF20 | Mostrar indicadores según el perfil. |
| RF21 | Consultar agenda semanal y filtrar el listado por fecha, veterinario y estado. |
| RF22 | Impedir citas activas superpuestas para un veterinario o mascota. |
| RF23 | Veterinario podrá consultar ficha clínica y antecedentes de mascotas. |
| RF24 | Buscar y paginar los listados principales de gestión. |
| RF25 | Consultar reportes de citas, servicios e ingresos por periodo según permisos. |
| RF26 | Recuperar o descartar borradores clínicos dentro de la sesión. |
| RF27 | Registrar fecha de próximo control opcional. |
| RF28 | Consultar saldo pendiente e impedir pagos superiores al saldo. |

## No funcionales
Mantener RNF1–RNF11 del informe y añadir/refinar:
- RNF12: proteger operaciones de modificación mediante POST, CSRF, autenticación y autorización en servidor.
- RNF13: validar datos de entrada en servidor y navegador cuando corresponda.
- RNF14: preservar integridad de los registros históricos; no permitir eliminación física desde la aplicación.
- RNF15: objetivo de respuesta media <= 3 segundos bajo carga y entorno local definidos; debe medirse.
- RNF16: disponer de procedimiento de respaldo y recuperación de BD.
- RNF17: organizar el código de forma modular con componentes reutilizables.
- RNF18: permitir navegación con teclado, etiquetas y contraste adecuado; verificar con pruebas de accesibilidad.

## Datos
- RD1: DNI de propietario único y válido de 8 dígitos.
- RD2: relación 1:N entre propietario y mascotas.
- RD3: atenciones vinculadas a cita, y por medio de ella a mascota y veterinario.
- RD4: cuenta de propietario asociada de manera única a su registro; un propietario puede existir sin cuenta.
- RD5: cita asociada a mascota, servicio y veterinario.
- RD6: solicitud aceptada podrá originar como máximo una cita; las citas presenciales no requieren solicitud.
- RD7: cada atención estará asociada a una cita confirmada, con una atención por cita.
- RD8: pago asociado a una atención y a un usuario receptor; varios pagos por atención.
- RD9: conservar historia al desactivar registros; cancelar citas y anular pagos sin borrado físico.
- RD10: servicio con descripción, precio referencial, duración y estado; costo acordado se conserva en atención.

## Interfaz
- RI1: identidad verde petróleo y diseño adaptable.
- RI2: formularios etiquetados, validación de campos y mensajes de error.
- RI3: menú diferenciado por rol.
- RI4: navegación interna lateral y navegación pública horizontal.
- RI5: búsqueda y paginación en listados; filtros específicos en agenda.
- RI6: verde para aceptar/confirmar/activar y rojo para rechazar/cancelar/anular; estados con texto; gris para cancelar edición.
- RI7: mantener componentes y estilos reutilizables.

## Navegación y personalización
- RN1: regreso al panel en máximo dos clics.
- RN2: propietario puede solicitar atención desde el panel seleccionando mascota y servicio, motivo y fecha preferida opcional, y enviando la solicitud. Recepción confirma horario; no es reserva automática. No afirmar tres clics totales para llenar los campos.
- RN3: URL interna sin sesión redirige a login; acceso no autorizado devuelve 403.
- RN4: acceso al historial clínico desde la ficha de mascota.
- RN5: acceso a programación desde una solicitud aceptada.
- RN6: acceso del veterinario a la atención desde su cita confirmada.
- RP01: panel según rol.
- RP02: indicadores relevantes a cada perfil.
- RP03: acceso del propietario limitado a sus propios registros.

## Matriz de permisos actualizada
C = crear; R = consultar; U = actualizar; E = cambio de estado; — = no autorizado. No se permiten eliminaciones físicas. Los permisos se verifican en servidor, no solo ocultando botones.
| Módulo | Administrador | Recepción | Veterinario | Propietario |
|---|---|---|---|---|
| Usuarios | CRUE | — | — | — |
| Propietarios | CRUE | CRU | R asignados | R propio |
| Mascotas | CRUE | CRU | R | R propias |
| Servicios | CRUE | R | R | R público |
| Solicitudes | R | RE | — | CR propias |
| Citas | R | CRUE | R asignadas | R propias |
| Atenciones | R | — | CR propias y R historia | — |
| Pagos | R | CRE (anular) | — | — |
| Reportes | R | R operativo | R asignado | — |

Decisiones de alcance: no edición de atenciones finalizadas (rectificación a definir), no auditoría avanzada, notificaciones automáticas, inventario o facturación electrónica. Actualizar los diagramas de casos de uso, secuencia, matriz CRUD y arquitectura después de validar estos requerimientos. El modelo conceptual OOHDM debe representar relaciones de dominio y el diseño abstracto ADV debe mantenerse separado de capturas visuales.
