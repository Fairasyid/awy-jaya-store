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
            
            // Fix buttons with electric gradient (exact string matches only!)
            $content = str_replace('from-electric to-neon text-slate-900', 'from-electric to-neon text-white', $content);
            $content = str_replace('bg-[#25D366] text-slate-900', 'bg-[#25D366] text-white', $content);
            $content = str_replace('bg-[#25D366] hover:bg-[#20BA5A] hover:shadow-lg hover:shadow-[#25D366]/30 transform hover:scale-[1.02] active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed text-slate-900', 'bg-[#25D366] hover:bg-[#20BA5A] hover:shadow-lg hover:shadow-[#25D366]/30 transform hover:scale-[1.02] active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed text-white', $content);
            $content = str_replace('text-slate-900 font-semibold rounded-2xl hover:shadow-xl hover:shadow-electric/25', 'text-white font-semibold rounded-2xl hover:shadow-xl hover:shadow-electric/25', $content);
            $content = str_replace('text-slate-900 text-sm font-semibold rounded-xl', 'text-white text-sm font-semibold rounded-xl', $content);
            
            // Revert logo SVG color inside colored box in NavBar and Footer
            $content = str_replace('<svg class="w-6 h-6 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>', '<svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>', $content);
            
            // Fix cart badge text color
            $content = str_replace('text-[10px] font-bold text-slate-900 rounded-full', 'text-[10px] font-bold text-white rounded-full', $content);
            
            // Fix SVG spinner in Checkout
            $content = str_replace('class="animate-spin h-5 w-5 text-slate-900"', 'class="animate-spin h-5 w-5 text-white"', $content);
            
            file_put_contents($path, $content);
        }
    }
}

foreach ($directories as $d) {
    fixButtons($d);
}
echo "Buttons safely fixed.\n";
