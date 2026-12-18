<?php
declare(strict_types=1);

function icon(string $name, int $size = 18, string $stroke = 'currentColor', string $extra = ''): string
{
    $paths = [
        'phone' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />',
        'home' => '<path d="M3 10.5 12 3l9 7.5" /><path d="M5.5 9.5V20a1 1 0 0 0 1 1H9a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h2.5a1 1 0 0 0 1-1V9.5" />',
        'info' => '<circle cx="12" cy="12" r="9" /><path d="M12 11v5.5" /><circle cx="12" cy="7.75" r="0.5" fill="currentColor" stroke="none" />',
        'box' => '<path d="M21 8.5 12 3 3 8.5 12 14l9-5.5Z" /><path d="M3 8.5V16l9 5 9-5V8.5" /><path d="M12 14v7" />',
        'question' => '<circle cx="12" cy="12" r="9" /><path d="M9.5 9.25a2.5 2.5 0 0 1 4.9.75c0 1.67-2.4 1.9-2.4 3.5" /><circle cx="12" cy="16.75" r="0.5" fill="currentColor" stroke="none" />',
        'document' => '<path d="M6 3.5h8l4 4V20a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4.5a1 1 0 0 1 1-1Z" /><path d="M14 3.5V8h4" /><path d="M8.5 12.5h7M8.5 16h5" />',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2" /><path d="m4 6.5 8 6.2 8-6.2" />',
        'mail2' => '<rect x="2" y="4" width="20" height="16" rx="2" /><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />',
        'pin' => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" /><circle cx="12" cy="10" r="3" />',
        'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" /><path d="m9 12 2 2 4-4" />',
        'image' => '<rect x="3" y="3" width="18" height="18" rx="2" /><circle cx="9" cy="9" r="2" /><path d="m21 15-3.09-3.09a2 2 0 0 0-2.82 0L6 21" />',
        'building' => '<rect x="4" y="2" width="16" height="20" rx="2" /><path d="M9 22v-4h6v4M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01" />',
        'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" /><circle cx="9" cy="7" r="4" /><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />',
        'download' => '<path d="M12 3v12m0 0 5-5m-5 5-5-5" /><path d="M4 17v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3" />',
        'award' => '<circle cx="12" cy="8" r="6" /><path d="M15.48 12.89 17 22l-5-3-5 3 1.52-9.11" />',
        'play' => '<polygon points="6 3 20 12 6 21 6 3" />',
    ];
    $sw = $name === 'phone' && $size <= 16 ? '2.5' : '2';
    return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="' . e($stroke) . '" stroke-width="' . $sw . '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"' . $extra . '>' . ($paths[$name] ?? '') . '</svg>';
}

function chevron_icon(string $class = ''): string
{
    return '<svg class="' . e($class) . '" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>';
}

function whatsapp_icon(int $size = 30): string
{
    return '<svg viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.472-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" /><path d="M12.004 2c-5.514 0-9.997 4.483-9.997 9.997 0 1.763.464 3.489 1.346 5.005L2 22l5.13-1.336a9.965 9.965 0 0 0 4.874 1.24h.004c5.514 0 9.996-4.483 9.996-9.997C21.999 6.483 17.518 2 12.004 2zm0 18.176h-.003a8.16 8.16 0 0 1-4.157-1.14l-.298-.177-3.045.793.813-2.968-.194-.305a8.156 8.156 0 0 1-1.253-4.382c0-4.508 3.669-8.177 8.18-8.177 2.185 0 4.238.852 5.783 2.398a8.126 8.126 0 0 1 2.395 5.786c0 4.508-3.67 8.172-8.221 8.172z" /></svg>';
}
