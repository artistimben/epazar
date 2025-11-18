{{-- 
    Merkezi Tema Renk Sistemi
    Bu dosya tüm sayfalarda kullanılır ve tema renklerini merkezi olarak yönetir
--}}
@php
    // Tema ayarlarını database'den yükle
    $primaryColor = \App\Models\Setting::get('theme_primary_color', '#fd7e14');
    $secondaryColor = \App\Models\Setting::get('theme_secondary_color', '#6c757d');
    $accentColor = \App\Models\Setting::get('theme_accent_color', '#0dcaf0');
    $successColor = \App\Models\Setting::get('theme_success_color', '#198754');
    $warningColor = \App\Models\Setting::get('theme_warning_color', '#ffc107');
    $dangerColor = \App\Models\Setting::get('theme_danger_color', '#dc3545');
    $primaryFont = \App\Models\Setting::get('theme_primary_font', 'roboto');
    $lineHeight = \App\Models\Setting::get('theme_line_height', '1.6');
@endphp

<style>
:root {
    /* ===== TEMA RENKLERİ (Database'den Dinamik) ===== */
    --theme-primary: {{ $primaryColor }};
    --theme-secondary: {{ $secondaryColor }};
    --theme-accent: {{ $accentColor }};
    --theme-success: {{ $successColor }};
    --theme-warning: {{ $warningColor }};
    --theme-danger: {{ $dangerColor }};
    
    /* Primary rengin tonları */
    --theme-primary-light: {{ $primaryColor }}15; /* 15% opacity */
    --theme-primary-dark: {{ $primaryColor }}dd;  /* darker */
    
    /* ===== GERİYE DÖNÜK UYUMLULUK (Eski renk isimleri) ===== */
    --alibaba-orange: {{ $primaryColor }};
    --alibaba-dark-orange: {{ $primaryColor }};
    --alibaba-blue: {{ $accentColor }};
    --alibaba-dark-blue: {{ $accentColor }};
    --alibaba-gray: #F5F5F5;
    --alibaba-dark-gray: #262626;
    --alibaba-text: #333333;
    --alibaba-light-gray: #FAFAFA;
    --alibaba-border: #E8E8E8;
    
    /* ===== YENİ RENK PALETİ ===== */
    --primary-purple: #8B5CF6;
    --primary-orange: {{ $primaryColor }};
    --primary-blue: {{ $accentColor }};
    --primary-green: {{ $successColor }};
    --primary-pink: #EC4899;
    --dark-bg: #1F2937;
    --light-bg: #F9FAFB;
    --border-color: #E5E7EB;
    --text-primary: #111827;
    --text-secondary: #6B7280;
    
    /* ===== TİPOGRAFİ ===== */
    --font-primary: '{{ $primaryFont }}', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    --line-height: {{ $lineHeight }};
    
    /* ===== GÖLGELER ===== */
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    
    /* ===== BORDER RADIUS ===== */
    --radius-sm: 4px;
    --radius-md: 8px;
    --radius-lg: 12px;
    --radius-xl: 16px;
    --radius-full: 9999px;
    
    /* ===== SPACING ===== */
    --spacing-xs: 4px;
    --spacing-sm: 8px;
    --spacing-md: 16px;
    --spacing-lg: 24px;
    --spacing-xl: 32px;
    
    /* ===== TRANSITIONS ===== */
    --transition-fast: 150ms ease;
    --transition-base: 300ms ease;
    --transition-slow: 500ms ease;
}

/* Koyu mod desteği (ileride kullanılabilir) */
@media (prefers-color-scheme: dark) {
    :root[data-theme="auto"] {
        --light-bg: #111827;
        --dark-bg: #F9FAFB;
        --text-primary: #F9FAFB;
        --text-secondary: #9CA3AF;
        --border-color: #374151;
    }
}
</style>

