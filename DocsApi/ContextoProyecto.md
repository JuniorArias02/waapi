\# Contexto del Proyecto



\## 1. Descripción



Este proyecto consiste en el desarrollo de un \*\*software personal para la gestión y seguimiento de actividades de QA (Quality Assurance)\*\*.



La herramienta está diseñada para ser utilizada inicialmente por \*\*una sola persona\*\*, quien será responsable de analizar proyectos de software, registrar requerimientos solicitados por empresas o usuarios, realizar pruebas, documentar resultados, registrar incidencias y generar informes profesionales.



El objetivo principal no es crear una plataforma colaborativa como Jira, Azure DevOps o similares, sino una herramienta personal enfocada en \*\*reducir el tiempo empleado en la organización, seguimiento y documentación de pruebas de software\*\*.



\---



\## 2. Objetivo principal



Centralizar en un único sistema toda la información relacionada con el análisis y testing de proyectos de software.



El sistema debe permitir:



\* Organizar proyectos.

\* Asociar proyectos con empresas.

\* Gestionar diferentes sedes de un mismo proyecto.

\* Registrar requerimientos solicitados por clientes o usuarios.

\* Registrar mejoras, cambios, nuevas funcionalidades y correcciones.

\* Crear y administrar casos de prueba.

\* Ejecutar pruebas.

\* Registrar resultados de las pruebas.

\* Registrar actividades realizadas durante un ciclo de pruebas.

\* Registrar incidencias y errores encontrados.

\* Adjuntar evidencias.

\* Mantener trazabilidad entre requerimientos, pruebas e incidencias.

\* Generar informes automáticamente.

\* Exportar información a DOCX y PDF.

\* Mantener un historial de las acciones realizadas.



\---



\## 3. Alcance



El sistema estará centrado principalmente en cuatro áreas:



\### 3.1 Gestión de proyectos



Cada proyecto representa un software o sistema que será analizado y probado.



Un proyecto pertenece a una empresa y puede tener múltiples sedes.



Ejemplo:



```text

Empresa: Empresa ABC



Proyecto:

Sistema de Gestión Hospitalaria



Sedes:

\- Cúcuta

\- Bucaramanga

\- Bogotá

```



\---



\### 3.2 Gestión de requerimientos



Los requerimientos representan solicitudes realizadas por la empresa, cliente o usuario del software.



No deben interpretarse exclusivamente como requisitos técnicos.



Pueden representar:



\* Mejoras.

\* Cambios.

\* Nuevas funcionalidades.

\* Correcciones solicitadas.

\* Modificaciones.

\* Solicitudes de usuario.

\* Ajustes de comportamiento.

\* Cambios visuales.

\* Cambios en procesos.



Ejemplo:



```text

REQ-001



Título:

Agregar búsqueda de pacientes por número de documento.



Tipo:

Mejora.



Prioridad:

Alta.



Descripción:

El usuario solicita poder buscar pacientes

utilizando directamente su número de documento.

```



Los requerimientos deben poder relacionarse con casos de prueba e incidencias cuando corresponda.



\---



\## 4. Gestión de QA



El sistema debe permitir documentar las pruebas realizadas sobre un proyecto.



La estructura principal será:



```text

Proyecto

&#x20;   ↓

Versión

&#x20;   ↓

Ciclo de pruebas

&#x20;   ↓

Casos de prueba

&#x20;   ↓

Ejecuciones

&#x20;   ↓

Resultado

&#x20;   ↓

Incidencias

```



Los resultados principales de una ejecución pueden ser:



\* PASS

\* FAIL

\* BLOCKED

\* NOT\_EXECUTED

\* SKIPPED



Los valores definitivos deben centralizarse en constantes, enums o configuración según la arquitectura utilizada.



\---



\## 5. Casos de prueba



Un caso de prueba representa una validación que debe realizarse sobre el sistema.



Debe poder contener:



\* Código.

\* Título.

\* Descripción.

\* Tipo.

\* Prioridad.

\* Precondiciones.

\* Pasos.

\* Resultado esperado.

\* Estado.



Ejemplo:



```text

CP-001



Título:

Crear paciente.



Precondiciones:

El usuario debe estar autenticado.



Pasos:



1\. Ingresar al módulo de pacientes.

2\. Seleccionar "Nuevo paciente".

3\. Completar los datos requeridos.

4\. Seleccionar "Guardar".



Resultado esperado:

El paciente debe ser registrado correctamente.

```



\---



\## 6. Ciclos de prueba



Un ciclo representa un conjunto de actividades de QA realizadas durante un periodo determinado.



Puede estar asociado a una versión específica del software.



Un ciclo debe permitir registrar:



\* Nombre.

\* Objetivo.

\* Alcance.

\* Versión.

\* Fecha de inicio.

\* Fecha de finalización.

\* Estado.

\* Actividades realizadas.

\* Casos ejecutados.

\* Incidencias encontradas.

\* Evidencias.

\* Conclusión.



\---



\## 7. Actividades del ciclo



Las actividades permiten registrar cronológicamente qué se realizó durante un ciclo.



No todas las actividades deben ser necesariamente casos de prueba.



Ejemplos:



```text

01\. Preparación del entorno.

02\. Verificación de autenticación.

03\. Validación del módulo de pacientes.

04\. Ejecución de pruebas de creación.

05\. Validación de reportes.

06\. Pruebas de regresión.

07\. Verificación de correcciones.

08\. Cierre del ciclo.

```



Las actividades deben conservar un orden para poder utilizarlas posteriormente en la generación de informes.



\---



\## 8. Incidencias



Las incidencias representan errores o comportamientos incorrectos encontrados durante las pruebas.



Una incidencia puede estar relacionada con:



\* Proyecto.

\* Requerimiento.

\* Caso de prueba.

\* Ejecución.

\* Sede.



Debe permitir registrar:



\* Código.

\* Título.

\* Descripción.

\* Pasos para reproducir.

\* Resultado esperado.

\* Resultado obtenido.

\* Severidad.

\* Prioridad.

\* Estado.

\* Fecha de reporte.

\* Fecha de resolución.

\* Solución aplicada.

\* Observaciones.



Ejemplo:



```text

BUG-001



Título:

Error al guardar paciente sin documento.



Resultado esperado:

El sistema debe impedir el registro.



Resultado obtenido:

El paciente se registra correctamente.



Severidad:

Alta.

```



\---



\## 9. Evidencias



Las evidencias permiten respaldar las pruebas realizadas y las incidencias encontradas.



El sistema debe permitir adjuntar diferentes tipos de archivos, por ejemplo:



\* JPG.

\* PNG.

\* WEBP.

\* GIF.

\* MP4.

\* WEBM.

\* MOV.

\* PDF.

\* DOCX.

\* XLSX.

\* TXT.

\* JSON.

\* ZIP.

\* Logs.

\* Otros formatos permitidos por configuración.



Los archivos no deben almacenarse directamente dentro de la base de datos.



La base de datos debe almacenar únicamente sus metadatos y ubicación.



Ejemplo:



```text

Nombre original:

error\_crear\_cita.mp4



Tipo:

video/mp4



Ruta:

storage/proyectos/15/evidencias/abc123.mp4



Tamaño:

18 MB

```



El almacenamiento físico debe gestionarse mediante el sistema de archivos o servicio de almacenamiento definido por la aplicación.



\---



\## 10. Sedes



Un proyecto puede utilizarse en múltiples sedes.



Ejemplo:



```text

Proyecto:

Sistema Hospitalario



Sedes:



\- Clínica Cúcuta

\- Clínica Bucaramanga

\- Clínica Bogotá

```



Las ejecuciones de pruebas e incidencias pueden estar asociadas a una sede específica cuando corresponda.



Sin embargo, no toda información del proyecto debe depender obligatoriamente de una sede.



\---



\## 11. Trazabilidad



Uno de los objetivos principales del sistema es mantener trazabilidad.



Debe ser posible seguir un flujo como:



```text

Requerimiento

&#x20;     ↓

Caso de prueba

&#x20;     ↓

Ejecución

&#x20;     ↓

Resultado

&#x20;     ↓

Incidencia

&#x20;     ↓

Evidencia

```



Ejemplo:



```text

REQ-015

Cambiar proceso de creación de citas

&#x20;       ↓

CP-032

Validar creación de citas

&#x20;       ↓

Ejecución #125

FAIL

&#x20;       ↓

BUG-018

Error al seleccionar especialista

&#x20;       ↓

evidencia.mp4

```



Esto permite conocer qué se solicitó, qué se probó, qué resultado se obtuvo y qué problemas fueron encontrados.



\---



\## 12. Generación de documentos



La generación de documentación es una funcionalidad fundamental del sistema.



Los documentos deben poder generarse automáticamente a partir de la información registrada.



El sistema debe contemplar como mínimo:



\### Informe de ciclo



Debe mostrar:



\* Información del proyecto.

\* Versión.

\* Ciclo.

\* Objetivo.

\* Alcance.

\* Periodo.

\* Actividades realizadas enumeradas.

\* Casos ejecutados.

\* Resultados.

\* Incidencias encontradas.

\* Evidencias relevantes.

\* Estadísticas.

\* Conclusión.



Ejemplo:



```text

1\. Actividades realizadas



1.1 Preparación del entorno

1.2 Validación del login

1.3 Prueba de pacientes

1.4 Prueba de citas

1.5 Pruebas de regresión

```



\### Informe de incidencias



Debe mostrar los errores encontrados durante un periodo o ciclo.



\### Informe de requerimientos



Debe mostrar las solicitudes realizadas, su estado y seguimiento.



\### Informe general de pruebas



Debe presentar un resumen completo del estado de calidad del proyecto.



\### Matriz de trazabilidad



Debe permitir relacionar:



```text

Requerimiento

&#x20;    ↓

Caso de prueba

&#x20;    ↓

Ejecución

&#x20;    ↓

Incidencia

```



\---



\## 13. Formatos de exportación



Los informes deben poder exportarse inicialmente a:



\* DOCX.

\* PDF.



La generación debe utilizar plantillas y datos estructurados para evitar construir documentos manualmente.



Los documentos generados deben conservarse asociados al proyecto y, cuando corresponda, al ciclo o requerimiento.



\---



\## 14. Usuario del sistema



Actualmente el software será utilizado por una sola persona.



Por lo tanto:



\* No existe colaboración entre usuarios.

\* No existen equipos.

\* No existen invitaciones.

\* No existen asignaciones de tareas.

\* No existen comentarios entre usuarios.

\* No se requiere un sistema complejo de permisos.



Se mantiene una entidad `usuarios` únicamente para autenticación y trazabilidad.



El sistema debe evitar implementar funcionalidades multiusuario innecesarias hasta que exista una necesidad real.



\---



\## 15. Filosofía del sistema



El software debe priorizar:



\### Rapidez



Registrar información de QA debe requerir la menor cantidad de pasos posible.



\### Organización



Toda la información de un proyecto debe encontrarse centralizada.



\### Trazabilidad



Debe ser posible conocer el origen y resultado de cada prueba.



\### Documentación automática



La información registrada durante el trabajo debe reutilizarse para generar informes.



\### Simplicidad



No debe convertirse en una herramienta pesada o burocrática.



\### Reutilización



Los casos de prueba, plantillas y estructuras deben poder reutilizarse cuando sea conveniente.



\---



\## 16. Estructura conceptual



La estructura principal del sistema es:



```text

Empresa

│

└── Proyecto

&#x20;   │

&#x20;   ├── Sedes

&#x20;   │

&#x20;   ├── Requerimientos

&#x20;   │

&#x20;   ├── Versiones

&#x20;   │

&#x20;   ├── Ciclos de prueba

&#x20;   │   │

&#x20;   │   ├── Actividades

&#x20;   │   ├── Ejecuciones

&#x20;   │   ├── Incidencias

&#x20;   │   └── Evidencias

&#x20;   │

&#x20;   ├── Casos de prueba

&#x20;   │   └── Pasos

&#x20;   │

&#x20;   ├── Incidencias

&#x20;   │

&#x20;   ├── Evidencias

&#x20;   │

&#x20;   └── Documentos

```



\---



\## 17. Principio fundamental



El sistema debe permitir que una actividad real de QA termine convirtiéndose automáticamente en información organizada y posteriormente en documentación.



Flujo esperado:



```text

TRABAJO REAL

&#x20;    ↓

Registro rápido

&#x20;    ↓

Información estructurada

&#x20;    ↓

Trazabilidad

&#x20;    ↓

Estadísticas

&#x20;    ↓

Informe

&#x20;    ↓

DOCX / PDF

```



El objetivo final es que el tester \*\*no tenga que realizar nuevamente el trabajo de documentación después de terminar las pruebas\*\*.



La información debe registrarse durante el proceso y el sistema debe encargarse de organizarla y convertirla en documentación profesional.



