<?php
$directories = [
    __DIR__ . '/resources/js/Pages',
    __DIR__ . '/resources/js/Pages/Components',
];

function processFile($filePath) {
    if (strpos($filePath, 'Admin') !== false || strpos($filePath, 'Auth') !== false) return;
    
    $content = file_get_contents($filePath);
    
    $content = str_replace('text-white', 'text-slate-900', $content);
    $content = str_replace('text-gray-400', 'text-slate-600', $content);
    $content = str_replace('text-gray-300', 'text-slate-700', $content);
    $content = str_replace('text-gray-500', 'text-slate-500', $content);
    $content = str_replace('text-white/90', 'text-slate-900/90', $content);
    $content = str_replace('text-white/70', 'text-slate-900/70', $content);
    $content = str_replace('text-white/60', 'text-slate-900/60', $content);
    $content = str_replace('bg-dark-900', 'bg-slate-50', $content);
    $content = str_replace('bg-dark-800', 'bg-white', $content);
    $content = str_replace('border-white/5', 'border-slate-200', $content);
    $content = str_replace('border-white/10', 'border-slate-300', $content);
    $content = str_replace('border-white/20', 'border-slate-400', $content);
    $content = str_replace('bg-white/5', 'bg-slate-100', $content);
    $content = str_replace('bg-white/10', 'bg-slate-200', $content);

    file_put_contents($filePath, $content);
    echo "Processed: $filePath\n";
}

function walkDir($dir) {
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        $fullPath = $dir . '/' . $file;
        if (is_dir($fullPath)) {
            if ($file !== 'Admin' && $file !== 'Auth') {
                walkDir($fullPath);
            }
        } else if (substr($fullPath, -4) === '.vue') {
            processFile($fullPath);
        }
    }
}

foreach ($directories as $dir) {
    walkDir($dir);
}
echo "Done.\n";
