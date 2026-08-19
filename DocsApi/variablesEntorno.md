# Regla de Variables de Entorno — API

## 1. Propósito

Toda configuración de la API que pueda variar entre entornos, instalaciones o despliegues debe gestionarse mediante variables de entorno.

El objetivo es evitar modificar el código fuente cuando cambie una configuración.

La regla principal es:

> Si un valor corresponde a configuración y no a lógica de negocio, debe poder configurarse mediante el entorno siempre que sea técnicamente viable.

La aplicación debe permitir realizar cambios mínimos en el código fuente al cambiar de:

- Desarrollo.
- Pruebas.
- Producción.
- Servidor.
- Dominio.
- Base de datos.
- Servicios externos.

---

## 2. Archivo de configuración

Laravel utilizará el archivo:

```text
.env
```

como fuente principal de configuración del entorno.

El código de la aplicación no debe depender directamente de valores escritos de forma fija cuando estos puedan ser configurados mediante `.env`.

---

## 3. Configuración centralizada

Las variables del `.env` deben ser consumidas preferiblemente mediante los archivos de configuración de Laravel:

```text
config/
├── app.php
├── database.php
├── cors.php
├── auth.php
└── ...
```

La lógica de negocio no debe acceder directamente a `env()` cuando pueda utilizar la configuración centralizada de Laravel.

Preferir:

```php
config('app.timezone');
```

en lugar de:

```php
env('APP_TIMEZONE');
```

La función `env()` debe utilizarse principalmente dentro de los archivos de configuración.

---

# 4. Aplicación

Las configuraciones generales de la aplicación deben poder definirse mediante variables de entorno.

Ejemplo:

```env
APP_NAME="QA Manager API"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_TIMEZONE=America/Bogota
```

La zona horaria debe ser configurable mediante `.env`.

No se deben establecer fechas o zonas horarias globales directamente en diferentes partes del código.

---

# 5. Zona horaria

La zona horaria global de la aplicación debe configurarse mediante el entorno.

Ejemplo:

```env
APP_TIMEZONE=America/Bogota
```

Laravel debe utilizar esta configuración como zona horaria principal.

No se debe establecer manualmente:

```php
date_default_timezone_set(...)
```

en diferentes archivos de la aplicación.

La zona horaria debe tener una única fuente de configuración.

---

# 6. Fechas y horas

La configuración relacionada con fechas y horas debe centralizarse.

Debe evitarse escribir formatos de fecha directamente en múltiples partes del sistema.

Cuando exista una configuración global de formato, esta debe poder modificarse mediante variables de entorno o configuración centralizada.

Ejemplo:

```env
APP_DATE_FORMAT=Y-m-d
APP_DATETIME_FORMAT=Y-m-d H:i:s
```

El código debe utilizar la configuración correspondiente en lugar de repetir valores directamente.

---

# 7. Base de datos

Toda configuración de conexión a base de datos debe estar definida mediante variables de entorno.

Ejemplo:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=qa_manager
DB_USERNAME=root
DB_PASSWORD=
```

No se deben escribir credenciales directamente en el código fuente.

---

# 8. CORS

La configuración de CORS debe ser controlable mediante variables de entorno.

Ejemplo:

```env
CORS_ALLOWED_ORIGINS=http://localhost:5173
CORS_ALLOWED_METHODS=*
CORS_ALLOWED_HEADERS=*
CORS_SUPPORTS_CREDENTIALS=true
```

El dominio permitido para el frontend debe poder cambiarse sin modificar el código fuente.

Ejemplo:

```env
CORS_ALLOWED_ORIGINS=http://localhost:5173
```

Desarrollo:

```env
CORS_ALLOWED_ORIGINS=http://localhost:5173
```

Producción:

```env
CORS_ALLOWED_ORIGINS=https://qa-manager.example.com
```

La configuración final debe ser consumida por la configuración de CORS de Laravel.

---

# 9. URL de la API

La URL principal de la aplicación debe configurarse mediante el entorno.

Ejemplo:

```env
APP_URL=http://localhost:8000
```

No se deben escribir dominios de producción directamente dentro del código.

---

# 10. JWT

Toda configuración relacionada con JWT debe ser configurable mediante variables de entorno.

Ejemplo:

```env
JWT_SECRET=
JWT_TTL=60
JWT_REFRESH_TTL=20160
```

Los valores pueden variar según el entorno.

El secreto JWT nunca debe almacenarse en el repositorio.

---

# 11. Servicios externos

Las credenciales y configuraciones de servicios externos deben gestionarse mediante `.env`.

Ejemplo:

```env
SERVICIO_URL=
SERVICIO_API_KEY=
SERVICIO_USUARIO=
SERVICIO_PASSWORD=
```

No escribir claves o credenciales directamente dentro de controladores, servicios o clases de dominio.

---

# 12. Almacenamiento

La configuración del almacenamiento debe poder modificarse mediante variables de entorno.

Ejemplo:

```env
FILESYSTEM_DISK=local
```

Si posteriormente se utiliza almacenamiento externo, el cambio debe realizarse mediante configuración del entorno siempre que sea posible.

---

# 13. Archivos y evidencias

La configuración relacionada con archivos debe poder parametrizarse.

Ejemplo:

```env
FILES_MAX_SIZE=51200
FILES_ALLOWED_TYPES=jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,mp4,webm
```

Los valores deben ser interpretados por la configuración correspondiente.

No repetir límites y extensiones directamente en múltiples validadores.

---

# 14. Correo

La configuración del correo debe mantenerse fuera del código fuente.

Ejemplo:

```env
MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME="${APP_NAME}"
```

---

# 15. Caché

La configuración del sistema de caché debe poder cambiarse mediante el entorno.

Ejemplo:

```env
CACHE_STORE=file
```

Si posteriormente se utiliza Redis u otro sistema, el cambio debe poder realizarse mediante configuración.

---

# 16. Cola de trabajos

Cuando se utilicen colas, su configuración debe estar definida mediante variables de entorno.

Ejemplo:

```env
QUEUE_CONNECTION=database
```

No acoplar la aplicación permanentemente a un único sistema de colas.

---

# 17. Registro de errores

La configuración de logs debe poder modificarse mediante el entorno.

Ejemplo:

```env
LOG_CHANNEL=stack
LOG_LEVEL=debug
```

En producción se debe evitar utilizar niveles de registro excesivamente detallados sin justificación.

---

# 18. Entornos

La aplicación debe poder ejecutarse en diferentes entornos sin modificar su código fuente.

### Desarrollo

```env
APP_ENV=local
APP_DEBUG=true
```

### Pruebas

```env
APP_ENV=testing
APP_DEBUG=false
```

### Producción

```env
APP_ENV=production
APP_DEBUG=false
```

Los valores específicos de cada entorno pertenecen a su configuración correspondiente.

---

# 19. Configuraciones propias del sistema

Si el sistema requiere una configuración propia que pueda cambiar con el tiempo, debe evaluarse primero si debe convertirse en variable de entorno.

Ejemplos:

```env
APP_NAME="QA Manager API"
APP_TIMEZONE=America/Bogota
APP_DATE_FORMAT=Y-m-d
APP_DATETIME_FORMAT=Y-m-d H:i:s

CORS_ALLOWED_ORIGINS=http://localhost:5173

FILES_MAX_SIZE=51200

JWT_TTL=60
```

No convertir automáticamente toda constante del sistema en una variable de entorno.

La variable debe representar una configuración real.

---

# 20. Valores sensibles

Nunca almacenar en el repositorio:

- Contraseñas.
- API Keys.
- Secretos JWT.
- Credenciales de base de datos.
- Tokens privados.
- Certificados privados.
- Credenciales de servicios externos.

El archivo `.env` debe permanecer fuera del control de versiones.

---

# 21. `.env.example`

El proyecto debe incluir un archivo:

```text
.env.example
```

Este archivo debe contener todas las variables necesarias para ejecutar correctamente la API, pero sin valores secretos reales.

Ejemplo:

```env
APP_NAME="QA Manager API"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_TIMEZONE=America/Bogota
APP_DATE_FORMAT=Y-m-d
APP_DATETIME_FORMAT=Y-m-d H:i:s

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=qa_manager
DB_USERNAME=root
DB_PASSWORD=

CORS_ALLOWED_ORIGINS=http://localhost:5173

JWT_SECRET=
JWT_TTL=60

FILESYSTEM_DISK=local
FILES_MAX_SIZE=51200
FILES_ALLOWED_TYPES=jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,mp4,webm

LOG_CHANNEL=stack
LOG_LEVEL=debug

CACHE_STORE=file
QUEUE_CONNECTION=database
```

---

# 22. Validación de variables

Las variables obligatorias deben validarse cuando sea necesario.

Si falta una variable crítica, la aplicación debe informar claramente cuál configuración falta.

No se debe permitir que una configuración crítica ausente provoque errores difíciles de identificar posteriormente.

---

# 23. No duplicar configuración

Una misma configuración no debe existir en diferentes lugares con valores distintos.

Incorrecto:

```text
.env
configuracionA.php
ServicioA.php
ControladorB.php
```

todos definiendo diferentes valores para la misma configuración.

Debe existir una única fuente de verdad.

---

# 24. No utilizar variables de entorno para lógica de negocio

Las variables de entorno deben representar configuración.

No deben utilizarse para almacenar información dinámica del negocio.

Incorrecto:

```env
USUARIO_ACTIVO=15
PROYECTO_ACTUAL=8
```

Correcto:

```env
APP_TIMEZONE=America/Bogota
JWT_TTL=60
FILES_MAX_SIZE=51200
```

La información del negocio debe almacenarse en la base de datos.

---

# 25. Cambios de configuración

Un cambio de configuración debe intentar realizarse mediante `.env` sin modificar el código fuente.

Ejemplo:

Si cambia el frontend:

```env
CORS_ALLOWED_ORIGINS=https://nuevo-frontend.com
```

No debe ser necesario modificar un controlador.

Si cambia la zona horaria:

```env
APP_TIMEZONE=America/Bogota
```

No debe ser necesario buscar y modificar múltiples archivos.

Si cambia la base de datos:

```env
DB_HOST=servidor-nuevo
DB_DATABASE=qa_manager
```

No debe ser necesario modificar clases de infraestructura.

---

# 26. Caché de configuración

Cuando se utilice la caché de configuración de Laravel, los cambios realizados en `.env` deben acompañarse del procedimiento correspondiente para limpiar o reconstruir la configuración.

Ejemplo:

```bash
php artisan config:clear
```

o, en producción cuando corresponda:

```bash
php artisan config:cache
```

---

# 27. Regla fundamental

> Toda configuración transversal de la API debe estar centralizada y ser modificable mediante variables de entorno siempre que sea técnicamente viable.

Esto incluye, entre otros:

- Aplicación.
- Entorno.
- Depuración.
- URL.
- Zona horaria.
- Fechas y horas.
- Base de datos.
- CORS.
- JWT.
- Archivos.
- Almacenamiento.
- Correo.
- Caché.
- Colas.
- Logs.
- Servicios externos.

El objetivo es que un cambio de infraestructura o configuración requiera **el mínimo cambio posible en el código fuente**.

La lógica de negocio no debe depender de configuraciones escritas directamente en el código.
