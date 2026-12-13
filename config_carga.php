<?php
// Carga la configuración local si existe; si no, usa la de ejemplo.
if (file_exists(__DIR__ . '/config.php')) {
    require_once __DIR__ . '/config.php';
} else {
    require_once __DIR__ . '/config.example.php';
}
