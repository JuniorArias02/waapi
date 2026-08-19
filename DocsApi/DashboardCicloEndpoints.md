# Arquitectura y Endpoints: Dashboard del Ciclo de Pruebas

## 1. Concepto Visual (UX/UI Recomendada)
El Ciclo de Pruebas es el **Centro de Mando** del QA. Cuando el usuario hace clic en un ciclo, el sistema debe redirigirlo a una vista inmersiva exclusiva para gestionar ese ciclo en particular.

**Estructura sugerida:**
1. **Header Fijo**:
   - Muestra el Nombre del Ciclo, su Estado (Planificado, En Progreso, etc.) y las Fechas.
   - Contiene una **Barra de Progreso visual**. Esta barra se debe calcular automáticamente en base a las estadísticas del endpoint de Resumen (`pass`, `fail`, `blocked`).

2. **Sistema de Pestañas (Tabs)**:
   - **Resumen**: Muestra y permite editar (usando el endpoint estándar `PUT /api/ciclos-prueba/{id}`) el Objetivo, Alcance y Conclusión del ciclo.
   - **Actividades**: Bitácora cronológica del trabajo manual realizado (Ej: "Preparación del entorno").
   - **Ejecuciones**: Tabla principal donde se listan las pruebas de casos formales que se hicieron en este ciclo. Incluye un botón para abrir un catálogo de casos y registrar una nueva ejecución.
   - **Incidencias**: Bugs encontrados exclusivamente vinculados a las ejecuciones de este ciclo.

---

## 2. Endpoints para el Dashboard

Para poblar las pestañas mediante carga progresiva (Lazy Loading), el Backend provee los siguientes endpoints especializados.

*(Nota: Reemplazar `{ciclo}` por el ID numérico del ciclo)*

### A. Resumen y Barra de Progreso
- **Endpoint**: `GET /api/ciclos-prueba/{ciclo}/resumen`
- **Descripción**: Obtiene la cabecera del ciclo y los datos calculados para pintar la barra de progreso.
- **Respuesta JSON Esperada**:
```json
{
  "mensaje": "Resumen del ciclo obtenido.",
  "datos": {
    "id": 1,
    "nombre": "Regresión UI v1.2",
    "estado": "planificado",
    "fecha_inicio": "2026-08-20 00:00:00",
    "fecha_fin": null,
    "objetivo": "Validar todos los componentes nuevos de la versión 1.2",
    "alcance": "Vistas de paciente y configuración",
    "conclusion": null,
    "progreso": {
      "pass": 15,
      "fail": 2,
      "blocked": 1,
      "total_ejecutadas": 18,
      "total_pruebas": 20,
      "porcentaje_ejecucion": 90
    }
  }
}
```

### B. Listado de Ejecuciones
- **Endpoint**: `GET /api/ciclos-prueba/{ciclo}/ejecuciones`
- **Descripción**: Devuelve un listado con el historial de pruebas formales realizadas (resultado de PASS/FAIL por cada caso de prueba probado).

### C. Casos Disponibles para Ejecutar (Catálogo)
- **Endpoint**: `GET /api/ciclos-prueba/{ciclo}/casos-disponibles`
- **Descripción**: Se usa cuando el usuario presiona "Nueva Ejecución". Devuelve **todos los Casos de Prueba del Proyecto** para que el QA seleccione cuál va a evaluar ahora mismo en este ciclo.

### D. Listado de Actividades (Bitácora)
- **Endpoint**: `GET /api/ciclos-prueba/{ciclo}/actividades`
- **Descripción**: Devuelve las tareas que el QA anotó en su bitácora. Estas tareas son para generar el PDF final, no son ejecuciones formales.

### E. Incidencias Vinculadas
- **Endpoint**: `GET /api/ciclos-prueba/{ciclo}/incidencias`
- **Descripción**: Extrae de forma automática solo los Bugs que nacieron a partir de las ejecuciones que se encuentran listadas en este ciclo específico.

---

## 3. Endpoints de Creación en el Ciclo

A continuación se detalla cómo el Frontend debe registrar los datos generados dentro del Ciclo:

### Registrar una Nueva Ejecución (Evaluar un Caso)
- **Endpoint**: `POST /api/ejecuciones`
- **Flujo**: El QA escoge un caso disponible del Catálogo, selecciona "PASS" o "FAIL" y manda esto.
- **JSON Payload**:
```json
{
  "ciclo_prueba_id": 1,
  "caso_prueba_id": 45,
  "resultado": "paso", 
  "observaciones": "El módulo respondió en menos de 1 segundo.",
  "fecha_ejecucion": "2026-08-19",
  "duracion_segundos": 120
}
```
*(Nota: Valores válidos para resultado: `paso`, `fallo`, `bloqueado`, `omitido`)*

### Crear una Incidencia desde una Ejecución
- **Endpoint**: `POST /api/incidencias`
- **Flujo**: Si en el paso anterior el resultado fue "FAIL", el tester puede reportar un BUG atado a esa ejecución.
- **JSON Payload**:
```json
{
    "proyecto_id": 1,
    "ejecucion_id": 150, 
    "codigo": "BUG-042",
    "titulo": "Error 500 al guardar paciente sin foto",
    "descripcion": "El servidor lanza un error fatal si el avatar viene nulo.",
    "severidad": "critica", 
    "prioridad": "alta",
    "estado": "nueva", 
    "fecha_reporte": "2026-08-19"
}
```
*(Nota: Valores válidos para severidad: `leve`, `moderada`, `mayor`, `critica`)*
*(Nota: Valores válidos para prioridad: `baja`, `media`, `alta`, `critica`)*
*(Nota: Valores válidos para estado: `nueva`, `asignada`, `en_progreso`, `resuelta`, `cerrada`, `reabierta`)*
