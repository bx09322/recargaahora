<?php
// debug.php - Ver logs manualmente

// Seguridad básica
$password = 'tu_password_secreto_123'; // CAMBIA ESTO

if (!isset($_GET['pass']) || $_GET['pass'] !== $password) {
    die('Acceso denegado');
}

$logFile = 'logs.txt';

// Mostrar contenido del log
if (file_exists($logFile)) {
    echo "<h2>📋 Logs de RecargaAhora</h2>";
    echo "<pre style='background:#1a1a1a;color:#00ff00;padding:20px;border-radius:8px;'>";
    echo htmlspecialchars(file_get_contents($logFile));
    echo "</pre>";
    
    echo "<br><a href='?pass={$password}&clear=1'>🗑️ Limpiar Logs</a>";
    
    // Opción para limpiar
    if (isset($_GET['clear'])) {
        file_put_contents($logFile, '');
        echo "<br><br>✅ Logs limpiados";
    }
} else {
    echo "No hay logs todavía";
}

echo "<br><br><a href='?pass={$password}'>🔄 Recargar</a>";
?>