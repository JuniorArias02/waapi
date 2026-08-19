# Seguridad

## 1. Propósito

Este documento define las reglas de seguridad para la API del proyecto.

La autenticación se realizará mediante **JWT (JSON Web Token)**.

Aunque actualmente el sistema será utilizado por una sola persona, la autenticación debe implementarse correctamente para mantener separada la identidad del usuario de la lógica de negocio y permitir una futura ampliación.

---

# 2. Autenticación

Todas las operaciones privadas de la API deben requerir autenticación mediante JWT.

Flujo:

```text
Login
  ↓
Credenciales
  ↓
Validación
  ↓
JWT
  ↓
Cliente
  ↓
Authorization: Bearer <token>
  ↓
Middleware
  ↓
API
```

Las credenciales nunca deben enviarse en URLs ni almacenarse en texto plano.

---

# 3. Contraseñas

Las contraseñas deben almacenarse utilizando un algoritmo de hashing seguro.

Nunca se debe almacenar:

```text
password123
```

ni ningún formato reversible.

Laravel debe utilizar su mecanismo de hashing recomendado.

Ejemplo:

```php
Hash::make($password);
```

La contraseña original nunca debe recuperarse desde la base de datos.

---

# 4. JWT

El token debe enviarse mediante:

```http
Authorization: Bearer <token>
```

No se debe enviar el JWT mediante:

```text
?token=...
```

ni como parte de URLs.

El token debe contener únicamente la información necesaria para identificar la sesión/autenticación.

No se deben almacenar datos sensibles dentro del payload.

---

# 5. Expiración

Los JWT deben tener un tiempo de expiración definido.

No se deben generar tokens permanentes.

La duración debe centralizarse en configuración y no estar escrita directamente en múltiples partes del código.

Ejemplo conceptual:

```text
JWT_TTL
JWT_REFRESH_TTL
```

Si posteriormente se implementa refresh token, deberá manejarse mediante un mecanismo separado y seguro.

---

# 6. Middleware

Las rutas privadas deben estar protegidas mediante middleware de autenticación.

Ejemplo conceptual:

```text
Route
  ↓
Middleware JWT
  ↓
Controller
```

Nunca se debe confiar únicamente en que el frontend o cliente haya ocultado una funcionalidad.

La API siempre debe validar la autenticación.

---

# 7. Usuario autenticado

El usuario autenticado debe obtenerse mediante el contexto de autenticación.

No se debe recibir un `usuario_id` desde el frontend para determinar quién realiza una acción cuando este dato puede obtenerse del JWT.

Incorrecto:

```json
{
  "usuario_id": 1
}
```

para identificar al usuario que ejecuta una operación.

Preferir:

```text
JWT
 ↓
Usuario autenticado
 ↓
Caso de uso
```

Esto evita que un cliente pueda intentar realizar acciones atribuyéndolas a otro usuario.

---

# 8. Autorización

Actualmente existe un único usuario funcional.

Por lo tanto, no se debe implementar un sistema complejo de roles y permisos.

Sin embargo, la arquitectura debe permitir añadir autorización posteriormente si el proyecto evoluciona.

No crear:

```text
roles
permisos
rol_permisos
```

hasta que exista una necesidad real.

---

# 9. CORS

La configuración de CORS debe estar centralizada.

No se deben definir orígenes permitidos directamente dentro de controladores.

Los valores deben gestionarse mediante configuración y variables de entorno.

Ejemplo:

```text
FRONTEND_URL
```

No se debe utilizar:

```text
Access-Control-Allow-Origin: *
```

para producción cuando la aplicación requiera restringir el acceso a un frontend específico.

---

# 10. Variables de entorno

Los secretos nunca deben estar directamente en el código fuente.

Esto incluye:

* JWT secret.
* Credenciales de base de datos.
* Claves API.
* Credenciales de almacenamiento.
* Credenciales de servicios externos.

Utilizar:

```text
.env
```

y archivos de configuración de Laravel.

Nunca subir `.env` al repositorio.

---

# 11. Respuestas de autenticación

Las respuestas relacionadas con autenticación deben ser consistentes.

Ejemplos:

```text
401 Unauthorized
```

cuando no existe una autenticación válida.

```text
403 Forbidden
```

cuando el usuario está autenticado pero no tiene autorización para realizar una operación.

No devolver información sensible sobre por qué una credencial específica falló.

---

# 12. Validación

Toda entrada proveniente del cliente debe validarse.

Esto incluye:

* JSON.
* Parámetros.
* Query strings.
* IDs.
* Archivos.
* Formularios.

Nunca se debe asumir que los datos enviados por el frontend son confiables.

---

# 13. Archivos

Las evidencias pueden contener imágenes, videos, documentos y otros archivos.

Todo archivo debe validarse antes de almacenarse.

Se debe controlar:

* Tamaño máximo.
* Tipo MIME.
* Extensión.
* Nombre.
* Ubicación de almacenamiento.

No se debe confiar únicamente en la extensión proporcionada por el cliente.

Los nombres físicos de los archivos deben generarse por el sistema para evitar colisiones y problemas de seguridad.

---

# 14. Base de datos

Las consultas deben utilizar mecanismos seguros de Laravel/Eloquent o consultas parametrizadas.

Nunca construir SQL concatenando directamente información recibida del usuario.

Incorrecto:

```php
DB::select("SELECT * FROM proyectos WHERE id = $id");
```

Preferir mecanismos parametrizados.

---

# 15. Asignación masiva

Los modelos Eloquent deben protegerse contra asignación masiva.

No se debe permitir que una petición HTTP pueda modificar campos sensibles arbitrariamente.

Los datos permitidos deben definirse explícitamente.

---

# 16. Logs

Los logs no deben almacenar:

* Contraseñas.
* JWT completos.
* Secretos.
* Claves API.
* Información sensible innecesaria.

Cuando sea necesario registrar información de autenticación, debe hacerse de forma segura.

---

# 17. Auditoría

Las operaciones importantes pueden registrarse en la tabla `auditoria`.

Ejemplos:

```text
CREAR_PROYECTO
ACTUALIZAR_PROYECTO
CREAR_REQUERIMIENTO
ACTUALIZAR_REQUERIMIENTO
EJECUTAR_PRUEBA
CREAR_INCIDENCIA
CERRAR_INCIDENCIA
GENERAR_DOCUMENTO
```

La auditoría debe registrar qué entidad cambió y qué operación se realizó.

---

# 18. Errores

No devolver excepciones internas, consultas SQL, rutas del servidor o información técnica sensible directamente al cliente.

En producción se deben utilizar respuestas controladas.

Ejemplo:

```json
{
  "mensaje": "Ha ocurrido un error interno."
}
```

Los detalles técnicos deben permanecer en los logs.

---

# 19. Producción

En producción:

```text
APP_DEBUG=false
```

No se debe ejecutar la aplicación productiva con información detallada de errores habilitada.

---

# 20. Principio fundamental

La seguridad debe aplicarse desde el backend.

El frontend puede mejorar la experiencia del usuario, pero nunca debe considerarse una capa de seguridad.

> **Todo dato recibido del cliente debe considerarse no confiable hasta ser validado.**
