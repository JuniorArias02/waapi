# Guía de Integración Frontend: Bitácora de Actividades (Ciclo de Pruebas)

Este documento especifica los endpoints y la estructura JSON para implementar la **Bitácora de Actividades** de un Ciclo de Prueba, incluyendo la funcionalidad de reordenamiento mediante Drag & Drop.

Todas las rutas asumen el prefijo `/api/ciclos-prueba/{ciclo_id}/actividades`.

---

## 1. Modelo de Datos (TypeScript)

Para actualizar tus interfaces en `src/modulos/ciclos/tipos/index.ts`:

```typescript
export interface ActividadCiclo {
    id: number;
    ciclo_prueba_id: number;
    orden: number;
    titulo: string;
    descripcion?: string | null;
    tipo?: string | null;          // Ej: 'setup', 'ejecucion', 'exploratorio', 'analisis'
    resultado?: string | null;     // Ej: 'pendiente', 'en_progreso', 'completado', 'cancelado'
    fecha_inicio?: string | null;  // ISO 8601 (Ej: "2026-08-19T10:00:00Z")
    fecha_fin?: string | null;     // ISO 8601
    observaciones?: string | null;
    created_at?: string;
    updated_at?: string;
}

export interface CrearActividadDTO extends Omit<ActividadCiclo, 'id' | 'ciclo_prueba_id' | 'orden' | 'created_at' | 'updated_at'> {}
export interface ActualizarActividadDTO extends CrearActividadDTO {}
```

---

## 2. Endpoints CRUD

### 2.1 Listar Actividades (`GET /`)
Obtiene todas las actividades del ciclo, **ordenadas ascendentemente por el campo `orden`**.

**Endpoint:** `GET /api/ciclos-prueba/{ciclo_id}/actividades`

**Respuesta Exitosa (200 OK):**
```json
{
    "mensaje": "Actividades obtenidas correctamente.",
    "datos": [
        {
            "id": 1,
            "ciclo_prueba_id": 5,
            "orden": 1,
            "titulo": "Preparación del entorno",
            "descripcion": "Restaurar BD de Staging.",
            "tipo": "setup",
            "resultado": "completado",
            "fecha_inicio": "2026-08-19T08:00:00Z",
            "fecha_fin": "2026-08-19T08:30:00Z",
            "observaciones": null
        }
    ]
}
```

### 2.2 Crear Actividad (`POST /`)
Agrega una nueva actividad a la bitácora. 
**Nota del Backend:** El backend asignará automáticamente el campo `orden` basándose en el último orden existente en el ciclo (ej. si hay 3, asignará `orden: 4`). No es necesario enviarlo desde el Frontend.

**Endpoint:** `POST /api/ciclos-prueba/{ciclo_id}/actividades`

**Payload Request:**
```json
{
    "titulo": "Pruebas exploratorias en Reportes",
    "descripcion": "Validar exportaciones PDF tras la actualización de la librería.",
    "tipo": "exploratorio",
    "resultado": "pendiente",
    "fecha_inicio": null,
    "fecha_fin": null,
    "observaciones": null
}
```

**Respuesta Exitosa (201 Created):** Retorna el objeto creado con su ID y su `orden` asignado.

### 2.3 Actualizar Actividad (`PUT /{id}`)
Actualiza la información de la actividad (cambiar título, marcar como completada, agregar fechas, etc.). **OJO:** No uses este endpoint para cambiar el `orden`.

**Endpoint:** `PUT /api/ciclos-prueba/{ciclo_id}/actividades/{id}`

**Payload Request:**
```json
{
    "titulo": "Pruebas exploratorias en Reportes",
    "descripcion": "Validar exportaciones PDF tras la actualización de la librería.",
    "tipo": "exploratorio",
    "resultado": "completado",
    "fecha_inicio": "2026-08-19T09:00:00Z",
    "fecha_fin": "2026-08-19T10:15:00Z",
    "observaciones": "Se encontraron detalles de formato en Safari."
}
```

### 2.4 Eliminar Actividad (`DELETE /{id}`)
**Endpoint:** `DELETE /api/ciclos-prueba/{ciclo_id}/actividades/{id}`
**Nota del Backend:** Al eliminar una actividad, el backend **reorganizará automáticamente** los campos `orden` del resto de actividades para no dejar huecos (ej. si eliminas el 2, el 3 pasa a ser 2).

---

## 3. Reordenamiento Drag & Drop

Dado que la tabla tiene una clave única `(ciclo_prueba_id, orden)`, intentar cambiar los órdenes uno por uno generaría conflictos SQL. Por ello, se provee un endpoint especial "Bulk" exclusivo para reordenar.

### 3.1 Reordenar Actividades (`PUT /reordenar`)
Cuando el usuario suelte el elemento (evento *onDragEnd*), debes enviar al backend un array con los **IDs de las actividades en su nuevo orden**.

**Endpoint:** `PUT /api/ciclos-prueba/{ciclo_id}/actividades/reordenar`

**Flujo en el Frontend:**
1. El usuario tiene las actividades con IDs `[10, 11, 12]`.
2. Arrastra la actividad ID `12` a la primera posición.
3. El estado local ahora es `[12, 10, 11]`.
4. Haces la petición PUT mandando ese arreglo de IDs exacto.

**Payload Request:**
```json
{
    "nuevo_orden": [12, 10, 11]
}
```

**Respuesta Exitosa (200 OK):**
```json
{
    "mensaje": "Actividades reordenadas correctamente."
}
```

> **Consideración UI/UX:** Recomendamos implementar *Optimistic UI Updates*. Es decir, actualiza visualmente la lista en el Frontend de forma inmediata al soltar el Drag & Drop, y envía la petición en background. Si la petición falla, muestra un Toast de error y revierte el estado local de la lista.
