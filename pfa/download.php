<?php
$file = $_GET['file'] ?? '';

if (!$file) {
    die("No file specified");
}

$path = __DIR__ . '/uploads/' . basename($file);

if (!file_exists($path)) {
    die("File not found");
}

/* Detect mime type instead of forcing PDF */
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $path);
finfo_close($finfo);

header('Content-Description: File Transfer');
header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . basename($path) . '"');
header('Content-Length: ' . filesize($path));

readfile($path);
exit;