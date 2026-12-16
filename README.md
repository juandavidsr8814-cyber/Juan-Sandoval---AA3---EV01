# GranReserva - API REST

API REST desarrollada con Laravel para la gestión de salones de eventos y solicitudes de reserva. El sistema permite que los anfitriones administren sus salones y que los clientes consulten opciones disponibles y soliciten reservas.

## 1. Descripción del proyecto

GranReserva es una API REST orientada a facilitar la gestión de salones para eventos. Permite que los anfitriones publiquen y administren sus salones, mientras que los clientes pueden consultar las opciones disponibles y solicitar reservas.

El proyecto se desarrolla como una aplicación backend, utilizando Laravel y una base de datos relacional.

## 2. Funcionalidades principales

- Registro e inicio de sesión de usuarios.
- Autenticación mediante Laravel Sanctum y tokens Bearer.
- Manejo de dos roles: anfitrión y cliente.
- Consulta de salones activos.
- Registro, actualización y desactivación de salones por parte de sus anfitriones.
- Solicitud de reservas por parte de los clientes.
- Consulta de reservas según el rol del usuario autenticado.
- Validación de fechas para impedir reservas en el pasado.
- Comprobación de disponibilidad para evitar cruces entre reservas pendientes y aprobadas.
- Cálculo automático del valor total de la reserva.
- Aprobación o rechazo de solicitudes por parte del anfitrión responsable.

## 3. Tecnologías utilizadas

| Tecnología | Uso |
|---|---|
| Laravel 13 | Framework backend |
| PHP 8.4.1 o superior | Lenguaje de programación |
| MariaDB 10.11.19 | Sistema de gestión de base de datos |
| Laravel Sanctum | Autenticación mediante tokens |
| Composer | Gestión de dependencias |
| XAMPP | Entorno local para MariaDB |
| Postman | Pruebas de los endpoints |

La conexión a MariaDB se realiza mediante el controlador `mysql` de Laravel.

## Estándar de codificación

Se aplica PSR-12 y las convenciones de Laravel: clases en PascalCase, métodos y variables en camelCase, y tablas y columnas en snake_case. El código se formatea con Laravel Pint (`vendor/bin/pint`).

## 4. Requisitos previos

Antes de ejecutar el proyecto, se requiere tener instalado:

- PHP 8.4.1 o superior.
- Composer.
- XAMPP con MariaDB.
- Git (opcional).
- Postman para probar los endpoints.

## 5. Instalación y configuración

### 5.1. Obtener el proyecto

Clonar el repositorio o descargar el proyecto y abrir su carpeta principal desde Visual Studio Code.

### 5.2. Instalar dependencias

Abrir una terminal en la carpeta del proyecto y ejecutar:

```bash
composer install
```

### 5.3. Configurar el archivo de entorno

Crear el archivo `.env` a partir del archivo de ejemplo.

En PowerShell:

```powershell
Copy-Item .env.example .env
```

Generar la clave de la aplicación:

```bash
php artisan key:generate
```

### 5.4. Configurar la base de datos

Iniciar MariaDB desde XAMPP y crear una base de datos llamada:

```text
granreserva_aa3_ev01
```

Configurar los siguientes valores en el archivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=granreserva_aa3_ev01
DB_USERNAME=root
DB_PASSWORD=
```

Estos valores corresponden a la configuración local utilizada durante el desarrollo. Si el entorno tiene credenciales diferentes, deben ajustarse según corresponda.

### 5.5. Ejecutar las migraciones

Ejecutar:

```bash
php artisan migrate
```

Este comando crea las tablas necesarias para el funcionamiento de la aplicación.

### 5.6. Limpiar la configuración

Ejecutar:

```bash
php artisan config:clear
```

### 5.7. Iniciar el servidor

Ejecutar:

```bash
php artisan serve
```

La API estará disponible localmente en:

```text
http://127.0.0.1:8000
```

Las rutas de la API utilizan el prefijo `/api`.

## 6. Roles de usuario

El sistema cuenta con dos roles:

**Anfitrión**
- Registrar salones.
- Actualizar sus propios salones.
- Desactivar sus salones.
- Consultar las reservas asociadas a sus salones.
- Aprobar o rechazar solicitudes de reserva.

**Cliente**
- Consultar salones disponibles.
- Solicitar reservas.
- Consultar sus propias reservas.

## 7. Endpoints de la API

### 7.1. Autenticación

| Método | Endpoint | Descripción |
|---|---|---|
| POST | `/api/register` | Registrar un usuario |
| POST | `/api/login` | Iniciar sesión |
| POST | `/api/logout` | Cerrar sesión |

### 7.2. Salones

| Método | Endpoint | Acceso |
|---|---|---|
| GET | `/api/salones` | Público |
| GET | `/api/salones/{id}` | Público |
| POST | `/api/salones` | Anfitrión autenticado |
| PATCH | `/api/salones/{id}` | Anfitrión propietario |
| DELETE | `/api/salones/{id}` | Anfitrión propietario |

La eliminación de salones se realiza de forma lógica mediante su desactivación, con el propósito de conservar la integridad de la información y el historial de reservas.

### 7.3. Reservas

| Método | Endpoint | Acceso |
|---|---|---|
| POST | `/api/reservas` | Cliente autenticado |
| GET | `/api/reservas` | Usuario autenticado |
| PATCH | `/api/reservas/{id}/estado` | Anfitrión propietario |

Los clientes solamente pueden consultar sus propias reservas. Los anfitriones pueden consultar las reservas asociadas a sus salones.

## 8. Autenticación y seguridad

Las rutas protegidas requieren autenticación mediante Laravel Sanctum.

Para realizar solicitudes autenticadas desde Postman, se debe incluir el token obtenido al iniciar sesión en el encabezado:

```text
Authorization: Bearer TOKEN
```

El sistema también valida los permisos según el rol del usuario y la propiedad del salón relacionado con cada operación.

No se deben compartir ni publicar los tokens de autenticación, contraseñas o el archivo `.env`.

## 9. Gestión de reservas

Las solicitudes de reserva se registran inicialmente con estado `pendiente`.

El sistema realiza las siguientes validaciones:

- El usuario debe tener el rol de cliente.
- El salón debe existir y estar activo.
- La fecha y hora de inicio deben ser posteriores al momento actual.
- La fecha y hora de finalización deben ser posteriores a la fecha de inicio.
- No deben existir reservas pendientes o aprobadas que se crucen con el periodo solicitado.

El valor total se calcula automáticamente teniendo en cuenta la duración de la reserva y el precio por hora del salón.

El anfitrión responsable puede cambiar el estado de una solicitud pendiente a `aprobada` o `rechazada`.

## 10. Pruebas de la API

Las pruebas de los endpoints se realizan mediante Postman.

Las capturas y la colección de Postman están en la carpeta `docs/`.

## 11. Uso de inteligencia artificial

Durante el desarrollo del proyecto se utilizó inteligencia artificial como herramienta de apoyo para resolver dudas técnicas, comprender conceptos de programación, identificar posibles errores, revisar fragmentos de código y organizar la documentación.

Las sugerencias obtenidas fueron revisadas y adaptadas al funcionamiento y a los requerimientos del proyecto.

La herramienta se utilizó como apoyo al proceso de aprendizaje y desarrollo, sin reemplazar la revisión y comprensión del código implementado.

---

**Autor:** Juan David Sandoval - Ficha 3336047

**Proyecto:** GranReserva-AA3-EV01  
**Tipo:** API REST backend  
**Framework:** Laravel 13