<?php
function log_error(string $tag, string $message): void {
    $dir = __DIR__ . '/../storage/logs';
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    $line = sprintf("[%s][%s] %s\n", date('Y-m-d H:i:s'), $tag, $message);
    file_put_contents($dir.'/app.log', $line, FILE_APPEND | LOCK_EX);
}
