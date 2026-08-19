<?php
$dir = 'database/migrations';
$files = scandir($dir);
$order = [
    'create_empresas_table.php' => 1,
    'create_proyectos_table.php' => 2,
    'create_sedes_table.php' => 3,
    'create_requerimientos_table.php' => 4,
    'create_versiones_table.php' => 5,
    'create_ciclos_prueba_table.php' => 6,
    'create_actividades_ciclo_table.php' => 7,
    'create_casos_prueba_table.php' => 8,
    'create_pasos_caso_prueba_table.php' => 9,
    'create_ejecuciones_caso_prueba_table.php' => 10,
    'create_incidencias_table.php' => 11,
    'create_evidencias_table.php' => 12,
    'create_etiquetas_table.php' => 13,
    'create_incidencia_etiquetas_table.php' => 14,
    'create_documentos_table.php' => 15,
    'create_auditoria_table.php' => 16,
];
foreach($files as $file) {
    if(preg_match('/^(\d{4}_\d{2}_\d{2}_\d{6})_(.+)$/', $file, $matches)) {
        $base = $matches[2];
        if(isset($order[$base])) {
            $newTime = sprintf('2026_08_14_%06d', 150000 + $order[$base]);
            $newName = $newTime . '_' . $base;
            rename($dir . '/' . $file, $dir . '/' . $newName);
            echo 'Renamed ' . $file . ' to ' . $newName . "\n";
        }
    }
}
