# Convenciones del Proyecto

## 1. Propósito

Este documento define las convenciones generales que deben seguirse durante el desarrollo del proyecto.

El objetivo es mantener un código:

* Consistente.
* Legible.
* Predecible.
* Fácil de mantener.
* Fácil de ampliar.
* Uniforme entre módulos.

Estas convenciones aplican al backend, base de datos, API, documentación y archivos del proyecto.

---

# 2. Idioma

Todo el código propio del proyecto debe utilizar **español**.

Esto incluye:

* Clases.
* Métodos.
* Variables.
* DTO.
* Casos de uso.
* Entidades.
* Enumeraciones.
* Repositorios.
* Requests.
* Resources.
* Rutas.
* Mensajes.
* Documentación.

Se mantienen en inglés únicamente términos técnicos propios de tecnologías o estándares cuando corresponda.

Ejemplos aceptables:

```text
JWT
HTTP
JSON
API
Laravel
Eloquent
Swagger
OpenAPI
DOCX
PDF
```

---

# 3. Nombres de clases

Las clases deben utilizar **PascalCase**.

Ejemplos:

```text
Proyecto
Requerimiento
CasoDePrueba
CicloDePrueba
Incidencia
EjecucionCasoPrueba
GenerarInformeCiclo
RepositorioProyecto
```

Evitar:

```text
proyecto
proyecto_model
Proyecto_model
PROYECTO
```

---

# 4. Métodos

Los métodos deben utilizar **camelCase**.

Ejemplos:

```php id="5f6vwp"
crearProyecto()
actualizarProyecto()
buscarPorId()
generarInforme()
registrarIncidencia()
ejecutarCasoPrueba()
```

Los nombres deben expresar claramente la acción realizada.

Evitar nombres genéricos:

```php id="l7g2o1"
hacer()
procesar()
ejecutar()
manejar()
accion()
```

cuando no permitan conocer qué hace realmente el método.

---

# 5. Variables

Las variables deben utilizar `camelCase`.

Ejemplo:

```php id="4st0hf"
$proyecto
$requerimiento
$casoPrueba
$fechaInicio
$resultadoEjecucion
```

Evitar:

```php id="o4n3sd"
$Proyecto
$caso_prueba
$CASOPRUEBA
```

---

# 6. Constantes

Las constantes deben utilizar `SCREAMING_SNAKE_CASE`.

Ejemplo:

```php id="r9v3of"
const MAXIMO_INTENTOS = 3;
const FORMATO_FECHA = 'Y-m-d';
```

Cuando el valor represente un concepto de negocio, se debe considerar utilizar una enumeración en lugar de una constante.

---

# 7. Enumeraciones

Las enumeraciones deben utilizar PascalCase para el nombre de la clase y nombres descriptivos para sus casos.

Ejemplo:

```php id="5x8gk3"
enum EstadoProyecto: string
{
    case ACTIVO = 'activo';
    case INACTIVO = 'inactivo';
    case FINALIZADO = 'finalizado';
}
```

Los valores almacenados deben utilizar `snake_case` cuando sean compuestos.

Ejemplo:

```text
en_pruebas
en_desarrollo
en_proceso
cerrado
```

---

# 8. Métodos booleanos

Los métodos que devuelven valores booleanos deben utilizar nombres que indiquen claramente una condición.

Preferir:

```php id="b7s5f3"
estaActivo()
estaCerrado()
puedeEjecutarse()
puedeCerrarse()
tieneIncidencias()
```

Evitar:

```php id="l7i2q5"
activo()
cerrado()
estado()
```

cuando el objetivo sea expresar una condición.

---

# 9. Base de datos

Los nombres de tablas deben utilizar:

```text
snake_case
```

y plural.

Ejemplos:

```text
usuarios
empresas
proyectos
sedes
requerimientos
versiones
ciclos_prueba
actividades_ciclo
casos_prueba
pasos_caso_prueba
ejecuciones_caso_prueba
incidencias
evidencias
documentos
etiquetas
auditoria
```

---

# 10. Columnas de base de datos

Las columnas deben utilizar `snake_case`.

Ejemplos:

```text
empresa_id
proyecto_id
caso_prueba_id
fecha_inicio
fecha_fin
fecha_ejecucion
created_at
updated_at
```

Evitar:

```text
empresaId
proyectoId
fechaInicio
```

---

# 11. Claves foráneas

Las claves foráneas deben seguir:

```text
nombre_entidad_id
```

Ejemplos:

```text
empresa_id
proyecto_id
sede_id
requerimiento_id
ciclo_prueba_id
caso_prueba_id
incidencia_id
usuario_id
```

---

# 12. Clave primaria

Las tablas utilizarán:

```text
id
```

como clave primaria, salvo que exista una necesidad justificada de utilizar otra estrategia.

---

# 13. Timestamps

Las tablas que representen entidades persistentes deben utilizar:

```text
created_at
updated_at
```

Cuando sea necesario registrar eventos específicos se deben utilizar nombres descriptivos.

Ejemplos:

```text
fecha_solicitud
fecha_reporte
fecha_resolucion
fecha_ejecucion
fecha_generacion
```

---

# 14. Fechas y horas

La aplicación debe utilizar una zona horaria global configurada.

No se deben crear fechas con zonas horarias diferentes dentro de módulos individuales.

Para fechas sin hora:

```text
YYYY-MM-DD
```

Para fecha y hora:

```text
YYYY-MM-DD HH:mm:ss
```

La presentación al usuario puede utilizar un formato diferente, pero el backend debe mantener una representación consistente.

---

# 15. Rutas API

Las rutas deben utilizar nombres de recursos en plural y `kebab-case` cuando existan nombres compuestos.

Ejemplos:

```http
/api/proyectos
/api/requerimientos
/api/casos-prueba
/api/ciclos-prueba
/api/incidencias
```

Evitar:

```http
/api/getProyectos
/api/crearProyecto
/api/casos_prueba
```

---

# 16. Métodos HTTP

Utilizar los métodos HTTP según su propósito.

```text
GET
```

Consultar información.

```text
POST
```

Crear recursos o ejecutar operaciones que no correspondan a una actualización convencional.

```text
PUT
```

Actualizar completamente un recurso.

```text
PATCH
```

Actualizar parcialmente un recurso.

```text
DELETE
```

Eliminar un recurso cuando corresponda.

---

# 17. Parámetros de ruta

Los parámetros deben utilizar nombres claros.

Ejemplo:

```http
GET /api/proyectos/{proyecto}
GET /api/proyectos/{proyecto}/requerimientos
GET /api/ciclos-prueba/{cicloPrueba}
```

No utilizar parámetros ambiguos como:

```text
{id}
{data}
{item}
{x}
```

cuando el contexto permita utilizar un nombre más descriptivo.

---

# 18. Query Parameters

Los parámetros de consulta deben utilizar `snake_case`.

Ejemplo:

```text
?page=1
&per_page=20
&fecha_inicio=2026-08-01
&fecha_fin=2026-08-14
```

---

# 19. JSON

Las respuestas JSON deben utilizar `snake_case` para nombres de propiedades.

Ejemplo:

```json id="k2b4wq"
{
  "id": 10,
  "nombre": "Sistema Hospitalario",
  "fecha_inicio": "2026-08-01",
  "fecha_fin": "2026-08-14"
}
```

No mezclar:

```json id="gjm4r7"
{
  "fecha_inicio": "...",
  "fechaFin": "..."
}
```

---

# 20. Respuestas API

Las respuestas deben mantener una estructura consistente.

Éxito:

```json id="c9e7c0"
{
  "mensaje": "Proyecto creado correctamente.",
  "datos": {}
}
```

Colección:

```json id="x3h2ac"
{
  "mensaje": "Proyectos obtenidos correctamente.",
  "datos": [],
  "meta": {}
}
```

Error:

```json id="1z9c2s"
{
  "mensaje": "Los datos enviados no son válidos.",
  "errores": {}
}
```

---

# 21. Mensajes

Los mensajes dirigidos al usuario deben estar en español.

Ejemplo:

```text
Proyecto creado correctamente.
La incidencia fue registrada correctamente.
El ciclo de pruebas fue cerrado correctamente.
No se encontró el proyecto solicitado.
```

Los mensajes deben ser claros y evitar información técnica innecesaria.

---

# 22. Código de negocio

El código debe preferir nombres explícitos sobre abreviaciones.

Preferir:

```text
$casoPrueba
$requerimiento
$incidencia
$ejecucion
```

Evitar:

```text
$cp
$req
$inc
$ej
```

Las abreviaciones solamente deben utilizarse cuando sean universalmente claras dentro del contexto.

---

# 23. Archivos

Los archivos de código deben utilizar nombres coherentes con su clase.

Ejemplo:

```text
Proyecto.php
CrearProyecto.php
ProyectoResource.php
CrearProyectoRequest.php
RepositorioProyecto.php
ProyectoModelo.php
```

Los archivos deben utilizar nombres en `PascalCase` cuando contengan clases PHP.

---

# 24. Migraciones

Las migraciones deben utilizar nombres descriptivos.

Ejemplo:

```text
create_empresas_table
create_proyectos_table
create_requerimientos_table
create_ciclos_prueba_table
create_incidencias_table
```

Las migraciones deben respetar el orden lógico de dependencias.

Por ejemplo:

```text
empresas
   ↓
proyectos
   ↓
sedes
```

---

# 25. Seeders

Los seeders deben utilizarse únicamente para información inicial o necesaria para desarrollo.

Ejemplos:

```text
UsuarioSeeder
EmpresaSeeder
ProyectoSeeder
```

No se deben utilizar seeders para solucionar datos que deberían ser creados mediante operaciones normales de la aplicación.

---

# 26. Factories

Las factories deben utilizar nombres coherentes:

```text
UsuarioFactory
EmpresaFactory
ProyectoFactory
RequerimientoFactory
CasoPruebaFactory
IncidenciaFactory
```

Los datos generados deben representar información razonablemente realista.

---

# 27. Validación

Las reglas de validación deben mantenerse organizadas.

Cuando una operación requiera múltiples reglas, se debe utilizar un `FormRequest`.

Ejemplo:

```text
CrearProyectoRequest
ActualizarProyectoRequest
CrearRequerimientoRequest
CrearIncidenciaRequest
EjecutarCasoPruebaRequest
```

No colocar grandes bloques de validación directamente en los controladores.

---

# 28. Excepciones

Las excepciones propias del negocio deben utilizar nombres descriptivos.

Ejemplos:

```text
ProyectoNoEncontrado
RequerimientoNoPuedeCerrar
CicloYaFinalizado
CasoPruebaNoPuedeEjecutarse
IncidenciaNoPuedeCerrarse
```

Evitar:

```text
ErrorProyecto
ErrorGeneral
ExceptionCustom
Problema
```

---

# 29. Documentación

Los archivos Markdown del proyecto deben utilizar nombres en `camelCase` o `PascalCase` de acuerdo con la convención definida para documentación.

Los archivos principales del contexto y reglas del proyecto deben utilizar nombres descriptivos.

Ejemplo:

```text
contextoProyecto.md
arquitectura.md
seguridad.md
swagger.md
convenciones.md
```

---

# 30. Comentarios en código

Los comentarios no deben utilizarse para explicar código obvio.

Evitar:

```php id="y1d4gp"
// Incrementar contador
$contador++;
```

Los comentarios deben utilizarse cuando sea necesario explicar:

* Una decisión arquitectónica.
* Una regla de negocio no evidente.
* Una solución no convencional.
* Una limitación técnica.
* Un comportamiento externo.

El código debe intentar ser suficientemente claro por sí mismo.

---

# 31. Funciones y métodos

Los métodos deben tener una única responsabilidad clara.

Evitar métodos excesivamente grandes.

Si una operación puede dividirse en responsabilidades independientes, se debe considerar separar la lógica.

No dividir métodos simplemente por reducir su cantidad de líneas.

La separación debe responder a una responsabilidad real.

---

# 32. Controladores

Los controladores deben ser pequeños.

No deben contener:

* Consultas complejas.
* Reglas de negocio.
* Procesamiento de archivos complejo.
* Generación de documentos.
* Lógica de múltiples entidades.

Estas responsabilidades deben delegarse a las capas correspondientes.

---

# 33. Consultas

Las consultas deben permanecer cerca de la capa de persistencia.

No realizar consultas complejas directamente desde controladores.

Evitar:

```php id="v4p2o5"
ProyectoModelo::where(...)
    ->where(...)
    ->with(...)
    ->join(...)
```

distribuido arbitrariamente por toda la aplicación.

Cuando una consulta sea compleja o reutilizable, debe encapsularse apropiadamente.

---

# 34. Archivos y almacenamiento

Las evidencias deben almacenarse fuera de la base de datos.

La base de datos únicamente debe guardar metadatos como:

```text
nombre
nombre_original
ruta
tipo
extension
tamano_bytes
```

Los nombres físicos de los archivos deben generarse automáticamente.

No utilizar directamente el nombre original como nombre físico cuando pueda producir colisiones o problemas de seguridad.

---

# 35. Generación de documentos

Los documentos generados deben utilizar nombres identificables.

Ejemplo:

```text
informe_ciclo_004_2026-08-14.pdf
informe_incidencias_2026-08-14.pdf
informe_requerimientos_2026-08-14.docx
```

Los nombres físicos pueden utilizar identificadores únicos cuando sea necesario.

La información visible para el usuario debe permanecer descriptiva.

---

# 36. Logs

Los logs deben utilizar mensajes descriptivos.

Ejemplo:

```text
Se inició la generación del informe del ciclo.
Se generó correctamente el informe del ciclo.
Error al generar el informe del ciclo.
```

No registrar información sensible.

---

# 37. Git

Los commits deben describir claramente el cambio realizado.

Preferir:

```text
feat: agregar gestión de requerimientos
feat: implementar ejecución de casos de prueba
fix: corregir cierre de incidencias
refactor: separar repositorio de proyectos
docs: actualizar documentación de arquitectura
test: agregar pruebas de creación de proyectos
```

Se recomienda utilizar una convención basada en:

```text
feat
fix
refactor
test
docs
chore
```

---

# 38. Principio de consistencia

Una vez definida una convención, no debe modificarse únicamente por preferencia individual dentro de una implementación.

Ejemplo:

Si el proyecto utiliza:

```text
fecha_inicio
```

no se debe crear posteriormente:

```text
fechaInicio
```

en otra tabla.

La consistencia general es más importante que una preferencia aislada.

---

# 39. Regla de simplicidad

Las convenciones existen para facilitar el desarrollo, no para generar burocracia.

No se deben crear reglas innecesarias.

Cuando una convención no aporte claridad, seguridad, mantenibilidad o consistencia, debe revisarse antes de incorporarla.

---

# 40. Principio fundamental

Todo código nuevo debe parecer que fue escrito por la misma persona que escribió el código existente.

La aplicación debe mantener una única forma de:

* Nombrar.
* Organizar.
* Validar.
* Responder.
* Consultar.
* Documentar.
* Manejar errores.
* Trabajar con fechas.
* Trabajar con archivos.

> **La consistencia es una característica técnica del proyecto y debe mantenerse durante todo su desarrollo.**
