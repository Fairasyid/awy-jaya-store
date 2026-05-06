const fs = require('fs');
const path = require('path');

const directories = [
    path.join(__dirname, 'resources', 'js', 'Pages'),
    path.join(__dirname, 'resources', 'js', 'Pages', 'Components'),
];

function processFile(filePath) {
    if (filePath.includes('Admin') || filePath.includes('Auth')) return;
    
    let content = fs.readFileSync(filePath, 'utf8');
    
    // Replace text-white with text-slate-900 (except inside buttons where text-white might be needed)
    // Actually, buttons usually have bg-gradient or bg-electric, so text-white is fine there.
    // It's tricky to exclude buttons.
    // Let's replace 'text-white' with 'text-slate-900' globally, then fix buttons later if needed.
    // But a safer way:
    content = content.replace(/text-white/g, 'text-slate-900');
    content = content.replace(/text-gray-400/g, 'text-slate-600');
    content = content.replace(/text-gray-300/g, 'text-slate-700');
    content = content.replace(/text-gray-500/g, 'text-slate-500');
    
    // Also change some borders
    content = content.replace(/border-white\/5/g, 'border-slate-200');
    content = content.replace(/border-white\/10/g, 'border-slate-300');
    content = content.replace(/border-white\/20/g, 'border-slate-400');
    
    // Backgrounds inside components (if any left)
    content = content.replace(/bg-dark-800/g, 'bg-white');
    content = content.replace(/bg-dark-700/g, 'bg-slate-50');
    
    fs.writeFileSync(filePath, content, 'utf8');
    console.log('Processed:', filePath);
}

function walkDir(dir) {
    const files = fs.readdirSync(dir);
    for (const file of files) {
        const fullPath = path.join(dir, file);
        if (fs.statSync(fullPath).isDirectory()) {
            if (file !== 'Admin' && file !== 'Auth') {
                walkDir(fullPath);
            }
        } else if (fullPath.endsWith('.vue')) {
            processFile(fullPath);
        }
    }
}

directories.forEach(walkDir);
