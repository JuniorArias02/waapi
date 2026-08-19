\# Swagger y documentación de API



\## 1. Propósito



Este documento define las reglas para documentar la API mediante \*\*OpenAPI/Swagger\*\*.



La documentación debe permitir conocer claramente:



\* Qué endpoints existen.

\* Qué parámetros reciben.

\* Qué información devuelven.

\* Qué errores pueden producir.

\* Qué autenticación requieren.

\* Qué estructura tienen las respuestas.



Swagger debe mantenerse actualizado junto con el desarrollo de la API.



\### 1.1 Estándar de Anotaciones

Toda la documentación en el código fuente debe realizarse utilizando los **Atributos nativos de PHP 8** (`#[OA\... ]`), ya que son el estándar moderno soportado por `l5-swagger` y `swagger-php`. 
No se deben utilizar bloques de comentarios tradicionales (`/** @OA\ ... */`).

Ejemplo:

```php
use OpenApi\Attributes as OA;

#[OA\Get(
    path: '/api/ejemplo',
    summary: 'Endpoint de ejemplo'
)]
```



\---



\# 2. Idioma



Toda la documentación de Swagger debe estar en español.



Esto incluye:



\* Títulos.

\* Descripciones.

\* Parámetros.

\* Ejemplos.

\* Respuestas.

\* Mensajes descriptivos.



Los nombres técnicos propios del protocolo HTTP o estándares no necesitan traducirse.



Ejemplo:



```text

GET

POST

PUT

PATCH

DELETE

Bearer

JSON

JWT

```



\---



\# 3. Endpoints



Los endpoints deben utilizar nombres relacionados con recursos.



Preferir:



```http

GET /api/proyectos

POST /api/proyectos

GET /api/proyectos/{id}

PUT /api/proyectos/{id}

DELETE /api/proyectos/{id}

```



Evitar:



```http

GET /api/getProyectos

POST /api/crearProyecto

POST /api/eliminarProyecto

```



\---



\# 4. Convención de URLs



Las URLs deben utilizar nombres en plural.



Ejemplo:



```text

/proyectos

/requerimientos

/casos-prueba

/incidencias

/ciclos-prueba

```



Los identificadores deben utilizarse como parámetros de ruta:



```text

/proyectos/{proyecto}

```



\---



\# 5. Autenticación Swagger



Las rutas protegidas deben documentar autenticación mediante Bearer JWT.



Conceptualmente:



```text

Authorization

Bearer <token>

```



Swagger debe permitir introducir el JWT mediante el mecanismo de autenticación definido por OpenAPI.



\---



\# 6. Operaciones



Cada endpoint debe documentar como mínimo:



\* Resumen.

\* Descripción.

\* Método HTTP.

\* URL.

\* Parámetros.

\* Request body cuando corresponda.

\* Respuesta exitosa.

\* Respuestas de error.

\* Autenticación.



\---



\# 7. Códigos HTTP



Utilizar códigos HTTP semánticamente correctos.



\### Éxito



```text

200 OK

```



Consulta o actualización exitosa.



```text

201 Created

```



Creación exitosa.



```text

204 No Content

```



Operación exitosa sin contenido de respuesta.



\### Errores del cliente



```text

400 Bad Request

```



Petición inválida.



```text

401 Unauthorized

```



No autenticado.



```text

403 Forbidden

```



No autorizado.



```text

404 Not Found

```



Recurso inexistente.



```text

422 Unprocessable Entity

```



Error de validación.



\### Error del servidor



```text

500 Internal Server Error

```



Error interno no controlado.



\---



\# 8. Estructura de respuestas



Las respuestas deben mantener una estructura consistente.



Ejemplo:



```json

{

&#x20; "mensaje": "Proyecto creado correctamente.",

&#x20; "datos": {

&#x20;   "id": 1,

&#x20;   "nombre": "Sistema Hospitalario"

&#x20; }

}

```



Para colecciones:



```json

{

&#x20; "mensaje": "Proyectos obtenidos correctamente.",

&#x20; "datos": \[],

&#x20; "meta": {}

}

```



La estructura definitiva debe centralizarse y reutilizarse.



\---



\# 9. Errores de validación



Los errores de validación deben documentarse como `422`.



Ejemplo:



```json

{

&#x20; "mensaje": "Los datos enviados no son válidos.",

&#x20; "errores": {

&#x20;   "nombre": \[

&#x20;     "El nombre es obligatorio."

&#x20;   ]

&#x20; }

}

```



\---



\# 10. Recursos



Los Resources de Laravel deben representar las respuestas públicas de la API.



No se deben exponer directamente los modelos Eloquent.



Ejemplo:



```text

ProyectoModelo

&#x20;     ↓

ProyectoResource

&#x20;     ↓

JSON

```



Esto permite controlar exactamente qué información se expone.



\---



\# 11. Paginación



Las colecciones grandes deben utilizar paginación.



Ejemplo:



```text

GET /api/proyectos?page=1\&per\_page=20

```



La respuesta debe incluir información de paginación cuando corresponda.



\---



\# 12. Filtros



Los filtros deben utilizar query parameters.



Ejemplo:



```text

GET /api/incidencias?estado=abierta\&prioridad=alta

```



No crear endpoints diferentes para cada combinación de filtros.



Evitar:



```text

/incidencias-abiertas

/incidencias-alta

/incidencias-abiertas-alta

```



\---



\# 13. Ordenamiento



Cuando un recurso permita ordenamiento, debe utilizar query parameters.



Ejemplo:



```text

?sort=created\_at

?sort=-created\_at

```



La implementación debe validar los campos permitidos para evitar ordenar por columnas no autorizadas.



\---



\# 14. Relaciones



Cuando sea necesario devolver información relacionada, se debe documentar explícitamente.



Ejemplo:



```json

{

&#x20; "id": 15,

&#x20; "titulo": "Error al crear paciente",

&#x20; "proyecto": {

&#x20;   "id": 1,

&#x20;   "nombre": "Sistema Hospitalario"

&#x20; }

}

```



No devolver automáticamente todas las relaciones de una entidad.



Cada endpoint debe devolver únicamente la información necesaria.



\---



\# 15. IDs



Los identificadores deben documentarse correctamente.



Ejemplo:



```yaml

id:

&#x20; type: integer

&#x20; format: int64

&#x20; example: 15

```



Los IDs recibidos desde URLs deben validarse antes de utilizarlos.



\---



\# 16. Fechas



Las fechas deben utilizar un formato consistente.



Para fechas:



```text

YYYY-MM-DD

```



Ejemplo:



```text

2026-08-14

```



Para fecha y hora:



```text

YYYY-MM-DDTHH:mm:ss

```



Ejemplo:



```text

2026-08-14T14:30:00

```



La zona horaria utilizada por la API debe estar definida globalmente en la configuración del proyecto.



\---



\# 17. Archivos



Los endpoints que reciban evidencias deben documentar correctamente `multipart/form-data`.



Ejemplo conceptual:



```text

POST /api/evidencias

Content-Type: multipart/form-data

```



Debe documentarse:



\* Archivo.

\* Tipo.

\* Descripción.

\* Relación con incidencia, ejecución o actividad.



\---



\# 18. Documentos



Los endpoints de generación de informes deben indicar claramente:



\* Tipo de informe.

\* Proyecto.

\* Ciclo cuando corresponda.

\* Formato.

\* Respuesta.



Ejemplo:



```text

POST /api/proyectos/{proyecto}/ciclos/{ciclo}/informes

```



Tipos posibles:



```text

ciclo

incidencias

requerimientos

pruebas

general

trazabilidad

```



\---



\# 19. Versionado



Si en el futuro la API requiere versionado, utilizar:



```text

/api/v1/...

```



La versión debe mantenerse en un único punto de configuración/ruteo.



No mezclar endpoints versionados y no versionados sin una razón clara.



\---



\# 20. Ejemplos



Los endpoints importantes deben incluir ejemplos realistas.



No utilizar únicamente:



```text

foo

bar

test

example

```



Los ejemplos deben representar datos relacionados con el dominio del sistema.



Ejemplo:



```json

{

&#x20; "nombre": "Sistema de Gestión Hospitalaria",

&#x20; "codigo": "SGH",

&#x20; "descripcion": "Sistema utilizado para gestionar procesos hospitalarios."

}

```



\---



\# 21. Regla de actualización



Cada vez que cambie un endpoint, también debe actualizarse su documentación.



Cambios que requieren actualizar Swagger:



\* Parámetros.

\* Request.

\* Response.

\* Códigos HTTP.

\* Autenticación.

\* Campos.

\* Descripciones.

\* Nuevos endpoints.

\* Endpoints eliminados.



Swagger no debe considerarse documentación secundaria.



Debe representar el contrato actual de la API.



\---



\# 22. Principio fundamental



La documentación OpenAPI representa el \*\*contrato entre frontend y backend\*\*.



Por lo tanto:



> \*\*Si Swagger dice una cosa y la API hace otra, existe un error del sistema.\*\*



La documentación debe mantenerse sincronizada con la implementación.



