<?php
$directories = [__DIR__ . '/resources/js/Pages', __DIR__ . '/resources/js/Pages/Components'];

function fixButtons($dir) {
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        $path = $dir . '/' . $file;
        if (is_dir($path)) {
            fixButtons($path);
        } elseif (substr($path, -4) === '.vue') {
            $content = file_get_contents($path);
            
            // Fix Add to Cart buttons
            $content = str_replace("'p-3 rounded-xl text-slate-900 transition-all duration-300 transform hover:scale-110 active:scale-95',", "'p-3 rounded-xl text-white transition-all duration-300 transform hover:scale-110 active:scale-95',", $content);
            
            // Fix pagination active button
            $content = str_replace("bg-electric text-slate-900 border-electric", "bg-electric text-white border-electric", $content);
            $content = str_replace("bg-gradient-to-r from-electric to-neon text-slate-900 border-transparent", "bg-gradient-to-r from-electric to-neon text-white border-transparent", $content);
            
            file_put_contents($path, $content);
        }
    }
}

foreach ($directories as $d) {
    fixButtons($d);
}
echo "Buttons safely fixed.\n";
