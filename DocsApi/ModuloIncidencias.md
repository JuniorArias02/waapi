# Arquitectura y Endpoints: Módulo de Incidencias (Bugs)

## 1. Concepto Visual (UX/UI Recomendada)
Aunque las incidencias nacen dentro de los ciclos o ejecuciones, su ciclo de vida y resolución ocurren a nivel de **Proyecto**. Por lo tanto, el módulo principal de Incidencias debe tratarse como una **Vista Independiente (Standalone)** a nivel de Proyecto (junto al menú de Versiones, Requerimientos, etc.).

**Estructura sugerida para la Pantalla Principal:**
1. **Vista de Tablero (Kanban)** o **Tabla de Datos Avanzada**:
   - Columnas/Filtros principales por **Estado** (`nueva`, `asignada`, `en_progreso`, `resuelta`, `cerrada`, `reabierta`).
   - Filtros secundarios por **Severidad** y **Prioridad** (usar badges de colores llamativos, ej. Rojo para `critica`, Amarillo para `mayor`).
2. **Panel de Detalle / Drawer Lateral**:
   - Al hacer clic en un Bug de la tabla/tablero, no cambies de página. Abre un panel lateral (Drawer) con todos los detalles del bug, permitiendo al usuario cambiar su estado, añadir la `solucion_aplicada` o vincular etiquetas, y guardarlo rápidamente.

---

## 2. Endpoints Disponibles (API CRUD Completa)
El Backend ya está preparado con un controlador REST (`IncidenciaController`) que soporta todas las operaciones necesarias para esta vista independiente. No hace falta agregar endpoints nuevos, solo consumir los existentes correctamente.

*(Nota: Reemplazar `{id}` por el ID numérico de la incidencia)*

### A. Listar Incidencias (Para poblar la Tabla o Kanban)
- **Endpoint**: `GET /api/incidencias`
- **Filtros por Query Params (Opcionales pero recomendados para la vista de Proyecto)**:
  - `?proyecto_id=1` (Obligatorio para no mezclar bugs de otros proyectos)
  - `?estado=nueva` (Si el frontend decide cargar columnas Kanban individualmente)
- **Respuesta JSON**:
```json
{
  "mensaje": "Incidencias obtenidas correctamente.",
  "datos": [
    {
      "id": 1,
      "codigo": "BUG-042",
      "titulo": "Error 500 al guardar paciente sin foto",
      "severidad": "critica",
      "prioridad": "alta",
      "estado": "nueva",
      "fecha_reporte": "2026-08-19 10:00:00",
      "etiquetas": ["UI", "Backend"]
    }
  ]
}
```

### B. Crear una Incidencia Manualmente
*(Si el QA quiere reportar un bug exploratorio que no está atado a una ejecución específica)*
- **Endpoint**: `POST /api/incidencias`
- **JSON Payload**:
```json
{
    "proyecto_id": 1,
    "codigo": "BUG-045",
    "titulo": "Botón desalineado en vista móvil",
    "descripcion": "En pantallas de 320px el botón de login se sale de la pantalla.",
    "pasos_reproduccion": "1. Abrir iPhone SE. 2. Ir a login.",
    "severidad": "leve",
    "prioridad": "baja",
    "estado": "nueva",
    "fecha_reporte": "2026-08-19",
    "etiquetas": ["Frontend", "CSS"]
}
```

### C. Ver Detalle de Incidencia (Para abrir el Drawer)
- **Endpoint**: `GET /api/incidencias/{id}`
- **Descripción**: Trae absolutamente todos los datos de la incidencia, incluyendo `resultado_esperado`, `resultado_obtenido`, `solucion_aplicada`, etc.

### D. Actualizar Estado o Datos (Gestión del Bug)
- **Endpoint**: `PUT /api/incidencias/{id}`
- **Flujo**: Cuando el desarrollador arregla el bug, o el QA cambia el estado a "Resuelta".
- **JSON Payload**:
```json
{
    "titulo": "Botón desalineado en vista móvil",
    "descripcion": "En pantallas de 320px el botón de login se sale de la pantalla.",
    "severidad": "leve",
    "prioridad": "baja",
    "estado": "resuelta",
    "fecha_resolucion": "2026-08-20",
    "solucion_aplicada": "Se agregó flex-wrap al contenedor padre del botón.",
    "etiquetas": ["Frontend", "CSS", "Resuelto"]
}
```
*(Importante: En el PUT se mandan las etiquetas de nuevo porque el backend las sobreescribe).*

### E. Eliminar un Bug (Si fue un falso positivo)
- **Endpoint**: `DELETE /api/incidencias/{id}`

---

## 3. Diccionarios de Datos Estrictos (Enums)
Para que los *Selects* o *Dropdowns* del frontend no fallen (Error 422), **siempre** enviar estos valores en minúsculas:

- **Severidad (`severidad`)**: `leve`, `moderada`, `mayor`, `critica`
- **Prioridad (`prioridad`)**: `baja`, `media`, `alta`, `critica`
- **Estados de Vida (`estado`)**: 
  1. `nueva` (Bug recién creado)
  2. `asignada` (Desarrollador asignado)
  3. `en_progreso` (Desarrollador trabajando)
  4. `resuelta` (Desarrollador dice que lo arregló)
  5. `cerrada` (QA valida que sí se arregló)
  6. `reabierta` (QA valida que sigue roto)

---
## Conclusión para el Agente Frontend
El backend ya está 100% preparado para soportar una vista global de Incidencias a nivel de Proyecto usando `GET /api/incidencias?proyecto_id={id}`. 
Enfoca tu esfuerzo en crear un componente visualmente atractivo (Kanban o DataGrid) y reutilizar un mismo formulario/drawer tanto para la creación (`POST`) como para la edición (`PUT`).
