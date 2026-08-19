# Guía de Integración Frontend: Dashboard de Versiones y Arquitectura de Planificación QA

Este documento describe la arquitectura y los endpoints necesarios para implementar el **Dashboard de Versiones**, así como las nuevas lógicas de negocio introducidas para gestionar el catálogo global de requerimientos y casos de prueba.

---

## 1. Conceptos Clave de la Arquitectura (NUEVO)

La arquitectura de pruebas ha sido diseñada para simular el comportamiento de herramientas profesionales de QA (como TestRail o Zephyr), utilizando un modelo de **Catálogo Global vs. Alcance Planificado**.

### 1.1 Catálogo Global
- **Requerimientos**: Pertenecen al Proyecto. Existen independientemente de cualquier versión.
- **Casos de Prueba**: Pertenecen al Proyecto (y opcionalmente a un Requerimiento). No tienen ninguna atadura directa a una versión. Son reutilizables.

### 1.2 Alcance Planificado (Scope)
- **Requerimientos de Versión**: Un requerimiento global puede ser "asignado" a una o múltiples versiones mediante una tabla pivote (`requerimiento_version`). Esto define el alcance de la versión.
- **Casos de Prueba Planificados**: Para que un caso de prueba entre en una versión, el flujo es el siguiente:
  1. Se crea un **Ciclo de Prueba** dentro de la Versión.
  2. Se agregan **Casos de Prueba** al Ciclo.
  3. Esto genera registros de ejecución con `resultado = 'pendiente'` y `fecha_ejecucion = null`.

> **Importante para el Frontend:** Cuando el usuario agregue casos a un ciclo, debes enviar un POST de creación de ejecuciones con el resultado en `pendiente`. Ya no es necesario ejecutarlos en el mismo instante.

---

## 2. Endpoints del Dashboard de Versiones

Todos los endpoints asumen el prefijo `/api/versiones/{version_id}/`.

### 2.1 Resumen y Avance (`GET /resumen`)
**Endpoint:** `GET /api/versiones/{version_id}/resumen`
**Descripción:** Retorna las estadísticas principales de la versión. El cálculo de cobertura (`porcentaje_ejecucion`) toma en cuenta el total de pruebas **planificadas** vs las ejecutadas (`paso`, `fallo`, `bloqueado`).

**Respuesta Exitosa (200 OK):**
```json
{
    "mensaje": "Resumen de versión obtenido.",
    "datos": {
        "cobertura": {
            "pass": 15,
            "fail": 2,
            "blocked": 1,
            "porcentaje_ejecucion": 45
        },
        "ultimo_ciclo": {
            "nombre": "Regresión V2.0",
            "estado": "en_progreso"
        },
        "proximo_foco": "Resolver BUG-012 antes de continuar: El login con Google crashea en iOS"
    }
}
```

### 2.2 Requerimientos Incluidos (`GET /requerimientos`)
**Endpoint:** `GET /api/versiones/{version_id}/requerimientos`
**Descripción:** Retorna **solamente** los requerimientos que han sido asociados a esta versión (el alcance de la versión).

**Respuesta Exitosa (200 OK):**
```json
{
    "mensaje": "Requerimientos obtenidos correctamente.",
    "datos": [
        {
            "id": 5,
            "codigo": "REQ-005",
            "titulo": "Login con SSO (Google)",
            "tipo": "mejora",
            "prioridad": "alta",
            "estado": "pendiente"
        }
    ]
}
```

### 2.3 Ciclos de Prueba (`GET /ciclos-prueba`)
**Endpoint:** `GET /api/versiones/{version_id}/ciclos-prueba`
**Descripción:** Lista todos los ciclos de prueba que pertenecen directamente a esta versión.

**Respuesta Exitosa (200 OK):**
```json
{
    "mensaje": "Ciclos de prueba obtenidos correctamente.",
    "datos": [
        {
            "id": 3,
            "nombre": "Humo V2.0",
            "estado": "COMPLETADO",
            "fecha_inicio": "2026-08-15T10:00:00Z"
        }
    ]
}
```

### 2.4 Casos de Prueba Planificados (`GET /casos-prueba`)
**Endpoint:** `GET /api/versiones/{version_id}/casos-prueba`
**Descripción:** Retorna el subconjunto del catálogo de casos de prueba que tienen ejecuciones (sean PENDIENTES o completadas) en los ciclos de esta versión.

**Respuesta Exitosa (200 OK):**
```json
{
    "mensaje": "Casos de prueba obtenidos correctamente.",
    "datos": [
        {
            "id": 12,
            "codigo": "CP-012",
            "titulo": "Validar SSO Google con cuenta no registrada",
            "estado": "activo",
            "pasos": [ ... ]
        }
    ]
}
```

### 2.5 Incidencias de la Versión (`GET /incidencias`)
**Endpoint:** `GET /api/versiones/{version_id}/incidencias`
**Descripción:** Retorna los bugs y defectos encontrados **durante la ejecución de pruebas** de esta versión. El backend navega automáticamente de `Versión -> Ciclos -> Ejecuciones -> Incidencias`.

**Respuesta Exitosa (200 OK):**
```json
{
    "mensaje": "Incidencias obtenidas correctamente.",
    "datos": [
        {
            "id": 4,
            "codigo": "BUG-004",
            "titulo": "Error 500 al redirigir del SSO",
            "severidad": "critica",
            "estado": "abierta"
        }
    ]
}
```

---

## 3. Guía de Planificación de Pruebas (Frontend)

Para integrar la funcionalidad de planificación ("Agregar Casos al Ciclo"), el frontend debe enviar las peticiones a la ruta de creación de Ejecuciones.

### Endpoint: Crear Ejecución (Planificar Caso)
**POST** `/api/ciclos-prueba/{ciclo_id}/ejecuciones` (o la ruta correspondiente en `EjecucionController`)

**Payload Recomendado para Planificar (Aún no probado):**
```json
{
    "caso_prueba_id": 12,
    "resultado": "pendiente",
    "fecha_ejecucion": null
}
```

> **Nota de Backend:** La base de datos tiene una regla estricta de **Idempotencia**. Un mismo Caso de Prueba NO puede estar dos veces en el mismo Ciclo de Pruebas. Si el usuario intenta agregar un caso que ya está en el ciclo (incluso en estado pendiente), la API retornará un error (409 Conflict o un error SQL). El frontend debería filtrar de la lista de selección los casos que ya están en el ciclo.

### Endpoint: Ejecutar Prueba (Test realizado)
Cuando el tester presione "Paso" o "Fallo", el frontend debe realizar un **PUT** o **PATCH** a la ejecución previamente creada.

```json
{
    "resultado": "paso",
    "fecha_ejecucion": "2026-08-19T14:30:00Z",
    "duracion_segundos": 120,
    "observaciones": "Login correcto"
}
```
