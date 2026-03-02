<?php
/**
 * Puente PHP → Python para ejecutar workflows
 * 
 * Este archivo permite llamar scripts de Python desde el código PHP de MiConsul
 * sin necesidad de mantener n8n corriendo.
 * 
 * Uso:
 *   require_once 'bridge/call_workflow.php';
 *   $result = call_workflow('fidelizacion', ['customer_id' => 123]);
 */

// Ruta base a los scripts Python
if (!defined('PYTHON_WORKFLOWS_PATH')) {
    define('PYTHON_WORKFLOWS_PATH', dirname(__DIR__) . '/workflows');
}

if (!defined('PYTHON_EXECUTABLE')) {
    // En Windows puede ser 'python' o 'python3'
    // En Linux/Mac suele ser 'python3'
    define('PYTHON_EXECUTABLE', PHP_OS_FAMILY === 'Windows' ? 'python' : 'python3');
}

/**
 * Ejecuta un workflow de Python
 * 
 * @param string $workflow_name Nombre del workflow (sin extensión ni prefijo wf_)
 * @param array $params Parámetros a pasar al workflow
 * @param int $timeout Tiempo máximo de ejecución en segundos
 * @return array Resultado del workflow
 */
function call_workflow(string $workflow_name, array $params = [], int $timeout = 60): array {
    $script_path = PYTHON_WORKFLOWS_PATH . "/wf_{$workflow_name}.py";
    
    // Verificar que el script existe
    if (!file_exists($script_path)) {
        return [
            'success' => false,
            'error' => "Workflow no encontrado: {$workflow_name}",
            'script_path' => $script_path
        ];
    }
    
    // Preparar parámetros como JSON
    $json_params = json_encode($params);
    
    // Escapar para shell
    if (PHP_OS_FAMILY === 'Windows') {
        $escaped_params = str_replace('"', '""', $json_params);
        $command = sprintf(
            '%s "%s" --params \'%s\' 2>&1',
            PYTHON_EXECUTABLE,
            $script_path,
            $escaped_params
        );
    } else {
        $escaped_params = escapeshellarg($json_params);
        $command = sprintf(
            '%s %s --params %s 2>&1',
            PYTHON_EXECUTABLE,
            escapeshellarg($script_path),
            $escaped_params
        );
    }
    
    // Ejecutar
    $output = [];
    $return_var = 0;
    
    // Usar proc_open para mejor control de timeout
    $descriptorspec = [
        0 => ['pipe', 'r'],  // stdin
        1 => ['pipe', 'w'],  // stdout
        2 => ['pipe', 'w']   // stderr
    ];
    
    $process = proc_open($command, $descriptorspec, $pipes);
    
    if (!is_resource($process)) {
        return [
            'success' => false,
            'error' => 'No se pudo iniciar el proceso Python'
        ];
    }
    
    // Configurar timeout
    stream_set_blocking($pipes[1], false);
    stream_set_blocking($pipes[2], false);
    
    $start_time = time();
    $output = '';
    $errors = '';
    
    while (true) {
        $read = [$pipes[1], $pipes[2]];
        $write = null;
        $except = null;
        
        $changed = stream_select($read, $write, $except, 1);
        
        if ($changed > 0) {
            if (in_array($pipes[1], $read)) {
                $output .= stream_get_contents($pipes[1]);
            }
            if (in_array($pipes[2], $read)) {
                $errors .= stream_get_contents($pipes[2]);
            }
        }
        
        $status = proc_get_status($process);
        
        if (!$status['running']) {
            break;
        }
        
        if (time() - $start_time > $timeout) {
            proc_terminate($process);
            fclose($pipes[0]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            proc_close($process);
            
            return [
                'success' => false,
                'error' => "Timeout: el workflow excedió {$timeout} segundos"
            ];
        }
    }
    
    fclose($pipes[0]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $return_var = proc_close($process);
    
    // Parsear resultado JSON
    $result = json_decode($output, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        return [
            'success' => false,
            'error' => 'Error parseando respuesta de Python',
            'raw_output' => $output,
            'raw_errors' => $errors,
            'return_code' => $return_var
        ];
    }
    
    return $result;
}

/**
 * Ejecuta workflow de fidelización para un paciente
 * 
 * @param int $customer_id ID del cliente
 * @return array Resultado del workflow
 */
function wf_fidelizacion(int $customer_id): array {
    return call_workflow('fidelizacion', ['customer_id' => $customer_id]);
}

/**
 * Ejecuta workflow de ticket de caja
 * 
 * @param int $sale_id ID de la venta
 * @return array Resultado del workflow
 */
function wf_ticket_caja(int $sale_id): array {
    return call_workflow('ticket_caja', ['sale_id' => $sale_id]);
}

/**
 * Ejecuta workflow de reporte diario de doctores
 * 
 * @param string|null $fecha Fecha del reporte (opcional, por defecto mañana)
 * @return array Resultado del workflow
 */
function wf_reporte_diario(?string $fecha = null): array {
    $params = [];
    if ($fecha) {
        $params['fecha'] = $fecha;
    }
    return call_workflow('reporte_diario', $params);
}

/**
 * Obtiene los logs recientes de workflows
 * 
 * @param int $limit Número máximo de logs
 * @return array Logs
 */
function get_workflow_logs(int $limit = 100): array {
    $log_file = dirname(__DIR__) . '/logs/workflows.json';
    
    if (!file_exists($log_file)) {
        return [];
    }
    
    $content = file_get_contents($log_file);
    $logs = json_decode($content, true);
    
    if (!is_array($logs)) {
        return [];
    }
    
    return array_slice($logs, 0, $limit);
}

/**
 * Obtiene estadísticas de workflows
 * 
 * @param int $hours Horas hacia atrás para calcular
 * @return array Estadísticas
 */
function get_workflow_stats(int $hours = 24): array {
    $logs = get_workflow_logs(1000);
    $cutoff = time() - ($hours * 3600);
    
    $recent = array_filter($logs, function($log) use ($cutoff) {
        $log_time = strtotime($log['timestamp'] ?? 'now');
        return $log_time > $cutoff;
    });
    
    $total = count($recent);
    $success = count(array_filter($recent, fn($l) => ($l['status'] ?? '') === 'success'));
    $error = count(array_filter($recent, fn($l) => ($l['status'] ?? '') === 'error'));
    
    return [
        'total' => $total,
        'success' => $success,
        'error' => $error,
        'success_rate' => $total > 0 ? round($success / $total * 100, 1) : 0,
        'hours' => $hours
    ];
}

// Si se llama directamente (testing)
if (php_sapi_name() === 'cli' && isset($argv[0]) && basename($argv[0]) === basename(__FILE__)) {
    // Test básico
    echo "=== Test de Bridge PHP-Python ===\n\n";
    
    // Test de fidelización
    echo "Test: wf_fidelizacion(1)\n";
    $result = wf_fidelizacion(1);
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
    
    // Test de logs
    echo "Logs recientes:\n";
    $logs = get_workflow_logs(5);
    foreach ($logs as $log) {
        echo "  [{$log['status']}] {$log['workflow']}: {$log['message']}\n";
    }
}
