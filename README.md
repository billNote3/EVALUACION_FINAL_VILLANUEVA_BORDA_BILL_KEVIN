# Respaldo Sur

Plataforma web desarrollada con **Laravel 12** bajo arquitectura **MVC** para conectar a voluntarios y donantes con organizaciones sociales de **Huancayo**, facilitando la coordinación de campañas de ayuda y el seguimiento de aportes ante problemáticas como eventos climáticos y el alza en el precio de los alimentos.

## Funcionalidades principales
- **Roles y permisos:** Acceso diferenciado para visitantes, voluntarios/donantes, organizaciones sociales y administradores.
- **Campañas de apoyo:** Publicación, búsqueda y filtrado por tipo de apoyo, estado y título, con paginación.
- **Trazabilidad de donaciones:** Registro de aportes (alimentos, agua, abrigo, insumos, apoyo económico, entre otros) y actualización de estado (*pendiente*, *recibida* o *cancelada*).
- **Gestión de voluntariado:** Inscripción a campañas con control de duplicidad y gestión de estados (*pendiente*, *aceptado* o *rechazado*).
- **Panel de resumen:** Vista con indicadores y accesos rápidos según el rol del usuario.

## Stack tecnológico
- **Backend:** PHP 8.3, Laravel 12 (Eloquent ORM, Policies, validaciones y seguridad CSRF/XSS/SQLi)
- **Frontend:** Blade, Bootstrap 5.3
- **Base de datos:** MySQL 8.0
- **Entorno y despliegue:** Docker y Docker Compose (incluye phpMyAdmin opcional y script `setup.ps1`)

## Instalación rápida
```powershell
.\setup.ps1

## Nota:
Este proyecto corresponde a un prototipo funcional con datos de demostración; no procesa pagos en línea y requiere ajustes adicionales (como HTTPS, aviso de privacidad y credenciales reales) antes de un despliegue productivo.
