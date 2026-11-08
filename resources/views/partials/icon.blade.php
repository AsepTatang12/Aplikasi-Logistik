@php
    $class = $class ?? 'w-[18px] h-[18px]';
    $icons = [
        'grid' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'arrow-down-circle' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v8M8.5 11.5 12 15l3.5-3.5"/>',
        'arrow-up-circle' => '<circle cx="12" cy="12" r="9"/><path d="M12 17V9M8.5 12.5 12 9l3.5 3.5"/>',
        'layers' => '<path d="M12 2 2 7l10 5 10-5-10-5Z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>',
        'box' => '<path d="M21 8 12 3 3 8v8l9 5 9-5V8Z"/><path d="M3 8l9 5 9-5"/><path d="M12 13v8"/>',
        'tag' => '<path d="M20.5 12.5 12.9 20a2 2 0 0 1-2.8 0l-7-7a2 2 0 0 1 0-2.9L10.6 2.6A2 2 0 0 1 12 2H19a2 2 0 0 1 2 2v7a2 2 0 0 1-.5 1.5Z"/><circle cx="15" cy="8" r="1.4"/>',
        'truck' => '<rect x="1" y="6" width="14" height="10" rx="1"/><path d="M15 10h4l3 3v3h-7z"/><circle cx="6" cy="18.5" r="1.6"/><circle cx="17.5" cy="18.5" r="1.6"/>',
        'briefcase' => '<rect x="2.5" y="7.5" width="19" height="12" rx="2"/><path d="M8 7.5V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v1.5"/><path d="M2.5 12.5h19"/>',
        'file-text' => '<path d="M6 2h9l5 5v13a1.5 1.5 0 0 1-1.5 1.5h-12A1.5 1.5 0 0 1 5 20V3.5A1.5 1.5 0 0 1 6.5 2Z"/><path d="M14 2v5h5"/><path d="M8.5 13h7M8.5 16.5h7"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.6-4 5-6 8-6s6.4 2 8 6"/>',
        'log-out' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/>',
        'menu' => '<path d="M3 6h18M3 12h18M3 18h18"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
        'bell' => '<path d="M18 8a6 6 0 1 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'trending-up' => '<path d="M22 7 13.5 15.5 8.5 10.5 2 17"/><path d="M16 7h6v6"/>',
        'trending-down' => '<path d="M22 17 13.5 8.5 8.5 13.5 2 7"/><path d="M16 17h6v-6"/>',
        'alert-triangle' => '<path d="M10.3 3.9 1.8 18a1.6 1.6 0 0 0 1.4 2.5h17.6a1.6 1.6 0 0 0 1.4-2.5L13.7 3.9a1.6 1.6 0 0 0-2.8 0Z"/><path d="M12 9v4M12 17h.01"/>',
        'chevron-right' => '<path d="m9 6 6 6-6 6"/>',
        'download' => '<path d="M12 3v12M7 10l5 5 5-5"/><path d="M4 19h16"/>',
        'filter' => '<path d="M4 4h16l-6.5 8v6l-3 2v-8L4 4Z"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
        'x' => '<path d="m5 5 14 14M19 5 5 19"/>',
    ];
@endphp
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="{{ $class }} shrink-0">
    {!! $icons[$name] ?? $icons['grid'] !!}
</svg>
