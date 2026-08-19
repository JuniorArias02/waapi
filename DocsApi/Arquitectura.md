\# Arquitectura del Proyecto



\## 1. Propósito



Este documento define las reglas arquitectónicas obligatorias para el desarrollo del software personal de gestión y seguimiento de QA.



El proyecto utiliza \*\*Laravel\*\* como framework backend y sigue una arquitectura \*\*modular basada en dominios, inspirada en Domain-Driven Design (DDD)\*\*.



El objetivo de esta arquitectura es mantener el código organizado por responsabilidades de negocio y evitar que la aplicación se convierta en un conjunto de controladores, modelos y servicios sin una separación clara.



\---



\# 2. Principio principal



La aplicación debe organizarse \*\*por dominio de negocio y no por tecnología\*\*.



No se debe crear una estructura global como:



```text

app/

├── Models/

├── Controllers/

├── Services/

├── Repositories/

└── Requests/

```



para todo el sistema.



En su lugar:



```text

app/

└── Modulos/

&#x20;   ├── Empresas/

&#x20;   ├── Proyectos/

&#x20;   ├── Requerimientos/

&#x20;   ├── Pruebas/

&#x20;   ├── Incidencias/

&#x20;   ├── Evidencias/

&#x20;   └── Documentos/

```



Cada módulo debe contener internamente sus propias responsabilidades.



\---



\# 3. Estructura general



La estructura principal será:



```text

app/

└── Modulos/

&#x20;   ├── Empresas/

&#x20;   ├── Proyectos/

&#x20;   ├── Requerimientos/

&#x20;   ├── Pruebas/

&#x20;   ├── Incidencias/

&#x20;   ├── Evidencias/

&#x20;   ├── Documentos/

&#x20;   └── Usuarios/

```



La cantidad definitiva de módulos podrá ajustarse cuando se implemente cada dominio, pero siempre se debe mantener el principio de organización por negocio.



\---



\# 4. Estructura interna de un módulo



Cada módulo debe seguir una estructura similar a:



```text

app/Modulos/NombreModulo/

│

├── Aplicacion/

│   ├── CasosDeUso/

│   ├── DTO/

│   └── Servicios/

│

├── Dominio/

│   ├── Entidades/

│   ├── Enumeraciones/

│   ├── Excepciones/

│   ├── Interfaces/

│   └── ObjetosValor/

│

├── Infraestructura/

│   ├── Modelos/

│   ├── Persistencia/

│   └── Repositorios/

│

├── Http/

│   ├── Controladores/

│   ├── Requests/

│   └── Resources/

│

├── Providers/

│

└── Routes/

```



No todos los módulos están obligados a utilizar todas las carpetas.



Si una responsabilidad no existe, no se debe crear una carpeta vacía únicamente para cumplir la estructura.



\---



\# 5. Dominio



La capa `Dominio` contiene las reglas y conceptos propios del negocio.



Debe ser la capa más independiente del framework.



Ejemplo:



```text

Dominio/

├── Entidades/

├── Enumeraciones/

├── Excepciones/

├── Interfaces/

└── ObjetosValor/

```



El dominio puede contener:



\* Entidades.

\* Objetos de valor.

\* Enumeraciones.

\* Reglas de negocio.

\* Excepciones de dominio.

\* Interfaces de repositorios.

\* Validaciones propias del negocio.



\## Regla fundamental



El dominio \*\*no debe depender de Laravel, Eloquent, HTTP, controladores, base de datos ni infraestructura\*\*.



No se debe importar dentro del dominio:



```php

Illuminate\\...

```



ni utilizar directamente:



```php

Model

Request

Controller

DB

Storage

Cache

```



El dominio debe poder entenderse independientemente de Laravel.



\---



\# 6. Entidades



Las entidades representan conceptos importantes del negocio.



Ejemplos:



```text

Empresa

Proyecto

Requerimiento

CasoDePrueba

CicloDePrueba

Incidencia

```



Las entidades de dominio no deben ser modelos Eloquent.



Eloquent pertenece a infraestructura.



Ejemplo conceptual:



```text

Dominio/

└── Entidades/

&#x20;   └── Proyecto.php

```



Mientras que:



```text

Infraestructura/

└── Modelos/

&#x20;   └── ProyectoModelo.php

```



representa la persistencia de esa entidad.



\---



\# 7. Enumeraciones



Los valores controlados por el negocio deben utilizar enumeraciones cuando sea conveniente.



Ejemplos:



```text

EstadoProyecto

EstadoRequerimiento

TipoRequerimiento

Prioridad

EstadoCasoPrueba

ResultadoEjecucion

EstadoIncidencia

SeveridadIncidencia

TipoCicloPrueba

```



Ejemplo:



```php

enum EstadoIncidencia: string

{

&#x20;   case ABIERTA = 'abierta';

&#x20;   case EN\_PROCESO = 'en\_proceso';

&#x20;   case RESUELTA = 'resuelta';

&#x20;   case CERRADA = 'cerrada';

}

```



No se deben distribuir cadenas mágicas por todo el sistema.



Evitar:



```php

if ($estado === 'resuelta')

```



cuando exista una enumeración correspondiente.



Preferir:



```php

if ($estado === EstadoIncidencia::RESUELTA)

```



\---



\# 8. Interfaces de repositorio



Las interfaces de repositorio pertenecen al dominio.



Ejemplo:



```text

Dominio/

└── Interfaces/

&#x20;   └── RepositorioProyecto.php

```



La interfaz define qué necesita el dominio, no cómo se almacena.



Ejemplo:



```php

interface RepositorioProyecto

{

&#x20;   public function buscarPorId(int $id): ?Proyecto;



&#x20;   public function guardar(Proyecto $proyecto): Proyecto;

}

```



El dominio no debe conocer si los datos provienen de:



\* MySQL.

\* PostgreSQL.

\* API externa.

\* Archivo.

\* Otro mecanismo de persistencia.



\---



\# 9. Infraestructura



La infraestructura contiene las implementaciones técnicas.



Aquí pertenece Laravel/Eloquent.



Ejemplo:



```text

Infraestructura/

├── Modelos/

├── Persistencia/

└── Repositorios/

```



Los modelos Eloquent deben permanecer en infraestructura.



Ejemplo:



```php

class ProyectoModelo extends Model

{

&#x20;   protected $table = 'proyectos';

}

```



Los repositorios concretos implementan las interfaces definidas por el dominio.



```text

Dominio

└── Interfaces

&#x20;     ↓

Infraestructura

└── Repositorios

```



\---



\# 10. Casos de uso



Los casos de uso representan acciones que el sistema permite realizar.



Deben encontrarse en:



```text

Aplicacion/CasosDeUso/

```



Ejemplos:



```text

CrearProyecto

ActualizarProyecto

RegistrarRequerimiento

CrearCasoDePrueba

EjecutarCasoDePrueba

RegistrarIncidencia

CerrarIncidencia

GenerarInformeCiclo

```



Un caso de uso debe coordinar el flujo de una operación.



No debe contener lógica HTTP.



No debe recibir directamente un `Request` de Laravel.



No debe devolver directamente una `Response` HTTP.



\---



\# 11. DTO



Los DTO permiten transportar información entre las diferentes capas.



Ejemplo:



```text

Aplicacion/

└── DTO/

&#x20;   └── CrearProyectoDTO.php

```



Los DTO deben representar datos necesarios para una operación y evitar pasar estructuras arbitrarias por toda la aplicación.



No se deben utilizar arrays sin estructura como mecanismo principal para transportar información compleja.



\---



\# 12. Controladores



Los controladores pertenecen a:



```text

Http/Controladores/

```



Su responsabilidad debe ser mínima.



Flujo:



```text

HTTP

&#x20;↓

Controller

&#x20;↓

Caso de uso

&#x20;↓

Dominio

&#x20;↓

Repositorio

&#x20;↓

Infraestructura

```



El controlador:



\* Recibe la petición.

\* Utiliza un Request para validación de entrada.

\* Construye el DTO.

\* Ejecuta el caso de uso.

\* Devuelve el Resource o respuesta correspondiente.



El controlador \*\*no debe contener lógica de negocio\*\*.



Evitar:



```php

public function store(Request $request)

{

&#x20;   // 100 líneas de lógica

}

```



Preferir:



```php

public function store(CrearProyectoRequest $request)

{

&#x20;   $dto = CrearProyectoDTO::desdeRequest($request);



&#x20;   $proyecto = $this->crearProyecto->ejecutar($dto);



&#x20;   return new ProyectoResource($proyecto);

}

```



\---



\# 13. Requests



Los Requests de Laravel pertenecen a:



```text

Http/Requests/

```



Su responsabilidad principal es validar la entrada proveniente de HTTP.



Ejemplo:



```text

CrearProyectoRequest

ActualizarProyectoRequest

CrearRequerimientoRequest

RegistrarIncidenciaRequest

```



Las validaciones relacionadas exclusivamente con HTTP pertenecen aquí.



Las reglas de negocio importantes deben permanecer en dominio.



\---



\# 14. Resources



Los Resources pertenecen a:



```text

Http/Resources/

```



Su responsabilidad es definir cómo se presentan los datos mediante la API.



No deben contener reglas de negocio.



Ejemplo:



```text

ProyectoResource

RequerimientoResource

IncidenciaResource

CicloPruebaResource

```



\---



\# 15. Dependencias entre capas



Las dependencias deben apuntar hacia el dominio.



Regla:



```text

HTTP

&#x20;↓

Aplicación

&#x20;↓

Dominio

&#x20;↑

Infraestructura

```



La infraestructura implementa las abstracciones del dominio.



El dominio no debe depender de infraestructura.



Está prohibido que:



```text

Dominio → Eloquent

Dominio → Laravel

Dominio → HTTP

Dominio → Base de datos

```



\---



\# 16. Regla para Eloquent



Eloquent se utilizará exclusivamente como mecanismo de persistencia.



Los modelos Eloquent:



\* No deben contener casos de uso.

\* No deben contener lógica compleja de negocio.

\* No deben decidir flujos de aplicación.

\* No deben reemplazar las entidades de dominio.



Las relaciones de persistencia pueden definirse en los modelos cuando sean necesarias para consultas y almacenamiento.



\---



\# 17. Servicios



Los servicios no deben utilizarse como un contenedor genérico para cualquier lógica.



No se debe crear:



```text

ProyectoService

UsuarioService

GeneralService

CommonService

HelperService

```



sin una responsabilidad clara.



Primero debe determinarse si la lógica pertenece a:



\* Dominio.

\* Caso de uso.

\* Repositorio.

\* Servicio de aplicación.

\* Servicio de dominio.



Los servicios de aplicación deben representar operaciones concretas o coordinación necesaria.



\---



\# 18. Reglas de negocio



Las reglas de negocio deben mantenerse cerca del dominio.



Ejemplo:



Si una incidencia no puede cerrarse sin una solución registrada, esa regla pertenece al dominio y no exclusivamente al controlador.



Incorrecto:



```text

Controller

└── if (...)

```



Correcto:



```text

Dominio

└── Incidencia

&#x20;   └── cerrar()

```



El controlador solamente solicita la operación.



\---



\# 19. Manejo de excepciones



Las excepciones específicas del negocio deben pertenecer al dominio:



```text

Dominio/

└── Excepciones/

```



Ejemplos:



```text

ProyectoNoEncontrado

IncidenciaNoPuedeCerrarse

CicloYaFinalizado

CasoDePruebaNoPuedeEjecutarse

```



Las excepciones técnicas pertenecen a las capas correspondientes.



\---



\# 20. Nomenclatura



Todo el código propio del proyecto debe estar en \*\*español\*\*.



Ejemplos:



```text

Proyecto

Requerimiento

Incidencia

CasoDePrueba

CicloDePrueba

EjecucionCasoPrueba

RepositorioProyecto

CrearProyecto

GenerarInformeCiclo

```



Evitar mezclar:



```text

ProyectoService

CrearRequirement

BugController

TestCaseRepository

```



Preferir:



```text

ServicioProyecto

CrearRequerimiento

IncidenciaController

RepositorioCasoDePrueba

```



Los nombres deben ser claros, descriptivos y consistentes.



\---



\# 21. Laravel no define la arquitectura del dominio



Laravel es una herramienta de infraestructura y entrega de funcionalidades del framework.



La arquitectura del negocio no debe adaptarse innecesariamente a las convenciones de Laravel.



La estructura de Laravel puede utilizarse donde corresponda, pero los módulos de negocio deben mantener su independencia.



\---



\# 22. Rutas



Cada módulo debe administrar sus propias rutas cuando corresponda.



Ejemplo:



```text

app/Modulos/Proyectos/Routes/api.php

app/Modulos/Requerimientos/Routes/api.php

app/Modulos/Incidencias/Routes/api.php

```



Las rutas deben apuntar a controladores del mismo módulo.

El archivo principal `routes/api.php` de Laravel **no debe contener rutas directamente**. Su única responsabilidad debe ser cargar dinámicamente los archivos de rutas de cada módulo.

Ejemplo de `routes/api.php`:

```php
<?php

$modulos = glob(app_path('Modulos/*/Routes/api.php'));

foreach ($modulos as $ruta) {
    require $ruta;
}
```



\---



\# 23. Providers



Cada módulo puede tener su propio Service Provider para registrar:



\* Bindings.

\* Repositorios.

\* Servicios.

\* Configuración específica.

\* Rutas.

\* Recursos necesarios para el módulo.



Ejemplo:



```text

Proyectos/

└── Providers/

&#x20;   └── ProyectoServiceProvider.php

```



\---



\# 24. Comunicación entre módulos



Los módulos deben comunicarse mediante contratos claros.



Evitar acceder directamente a clases internas de otro módulo.



Ejemplo incorrecto:



```text

Incidencias

&#x20;  ↓

accede directamente al Modelo Eloquent de Proyectos

```



Preferir:



```text

Incidencias

&#x20;  ↓

Contrato / Caso de uso / Servicio

&#x20;  ↓

Proyectos

```



Cada módulo debe controlar sus propias reglas.



\---



\# 25. Generación de documentos



La generación de DOCX y PDF pertenece al módulo de documentos y/o a servicios de aplicación relacionados.



Los casos de uso pueden solicitar:



```text

GenerarInformeCiclo

GenerarInformeIncidencias

GenerarInformeRequerimientos

GenerarInformeGeneral

```



La generación física del archivo debe permanecer en infraestructura.



El dominio no debe conocer librerías de generación de PDF o DOCX.



\---



\# 26. Archivos y evidencias



Las evidencias pueden ser imágenes, videos, documentos, logs u otros archivos permitidos.



La lógica de almacenamiento pertenece a infraestructura.



El dominio únicamente debe trabajar con conceptos como:



```text

Evidencia

Archivo

Ruta

Tipo

Tamaño

```



No debe utilizar directamente:



```php

Storage::put(...)

```



dentro del dominio.



\---



\# 27. Regla de simplicidad



La arquitectura debe ser suficientemente estructurada para mantener el proyecto limpio, pero no debe convertirse en sobreingeniería.



No crear abstracciones, interfaces, servicios o módulos que no tengan una necesidad real.



La regla es:



> \*\*Separar responsabilidades, no crear complejidad innecesaria.\*\*



\---



\# 28. Regla para nuevas funcionalidades



Antes de crear una nueva clase, se debe determinar:



1\. ¿A qué dominio pertenece?

2\. ¿Es una regla de negocio?

3\. ¿Es un caso de uso?

4\. ¿Es persistencia?

5\. ¿Es HTTP?

6\. ¿Es infraestructura?

7\. ¿Es una funcionalidad transversal?



Nunca se debe colocar una clase simplemente en la primera carpeta disponible.



\---



\# 29. Flujo arquitectónico obligatorio



El flujo esperado para una operación de negocio es:



```text

Cliente

&#x20;  ↓

Ruta

&#x20;  ↓

Controller

&#x20;  ↓

Request

&#x20;  ↓

DTO

&#x20;  ↓

Caso de Uso

&#x20;  ↓

Dominio

&#x20;  ↓

Interfaz de Repositorio

&#x20;  ↓

Implementación del Repositorio

&#x20;  ↓

Eloquent / Persistencia

&#x20;  ↓

Base de Datos

```



Para una consulta:



```text

Cliente

&#x20;  ↓

Controller

&#x20;  ↓

Caso de Uso

&#x20;  ↓

Repositorio

&#x20;  ↓

Infraestructura

&#x20;  ↓

Base de Datos

&#x20;  ↓

Dominio / DTO

&#x20;  ↓

Resource

&#x20;  ↓

Cliente

```



\---



\# 30. Regla final



Toda implementación nueva debe respetar esta arquitectura antes de considerarse terminada.



Si existe un conflicto entre una implementación rápida y la separación correcta de responsabilidades, se debe priorizar la arquitectura.



Sin embargo, no se debe introducir complejidad arquitectónica que no aporte valor al proyecto.



La arquitectura debe permitir que el sistema pueda crecer en el futuro sin perder la simplicidad de una herramienta personal.



\*\*Principio rector:\*\*



> Organizar el software por lo que hace el negocio, no por las tecnologías utilizadas para construirlo.



