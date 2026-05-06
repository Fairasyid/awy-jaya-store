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
            
            // Fix buttons with electric gradient
            $content = str_replace('from-electric to-neon text-slate-900', 'from-electric to-neon text-white', $content);
            $content = str_replace('bg-[#25D366] text-slate-900', 'bg-[#25D366] text-white', $content);
            $content = str_replace('bg-electric text-slate-900', 'bg-electric text-white', $content);
            $content = preg_replace('/text-slate-900(?=.*?bg-gradient-to-r)/s', 'text-white', $content); // Basic regex heuristic for specific buttons, but str_replace is safer.
            
            // Revert logo SVG color inside colored box in NavBar and Footer
            $content = str_replace('<svg class="w-6 h-6 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>', '<svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>', $content);
            
            // Fix cart badge text color
            $content = str_replace('font-bold text-slate-900 rounded-full', 'font-bold text-white rounded-full', $content);
            
            // In PromoSection, we want "Limited Time Offer" and code AWYJAYA50 to stand out
            // Actually slate-900 is fine on light bg.

            // Fix HeroSection "Beli Sekarang" and stats
            // "Jelajahi Produk Kami" was matched by from-electric to-neon.
            
            file_put_contents($path, $content);
        }
    }
}

foreach ($directories as $d) {
    fixButtons($d);
}
echo "Buttons fixed.\n";
