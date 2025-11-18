
<?php
    // Tema ayarlarını database'den yükle
    $primaryColor = \App\Models\Setting::get('theme_primary_color', '#fd7e14');
    $secondaryColor = \App\Models\Setting::get('theme_secondary_color', '#6c757d');
    $accentColor = \App\Models\Setting::get('theme_accent_color', '#0dcaf0');
    $successColor = \App\Models\Setting::get('theme_success_color', '#198754');
    $warningColor = \App\Models\Setting::get('theme_warning_color', '#ffc107');
    $dangerColor = \App\Models\Setting::get('theme_danger_color', '#dc3545');
    $primaryFont = \App\Models\Setting::get('theme_primary_font', 'roboto');
    $lineHeight = \App\Models\Setting::get('theme_line_height', '1.6');
?>

<style>
:root {
    /* ===== TEMA RENKLERİ (Database'den Dinamik) ===== */
    --theme-primary: <?php echo e($primaryColor); ?>;
    --theme-secondary: <?php echo e($secondaryColor); ?>;
    --theme-accent: <?php echo e($accentColor); ?>;
    --theme-success: <?php echo e($successColor); ?>;
    --theme-warning: <?php echo e($warningColor); ?>;
    --theme-danger: <?php echo e($dangerColor); ?>;
    
    /* Primary rengin tonları */
    --theme-primary-light: <?php echo e($primaryColor); ?>15; /* 15% opacity */
    --theme-primary-dark: <?php echo e($primaryColor); ?>dd;  /* darker */
    
    /* ===== GERİYE DÖNÜK UYUMLULUK (Eski renk isimleri) ===== */
    --alibaba-orange: <?php echo e($primaryColor); ?>;
    --alibaba-dark-orange: <?php echo e($primaryColor); ?>;
    --alibaba-blue: <?php echo e($accentColor); ?>;
    --alibaba-dark-blue: <?php echo e($accentColor); ?>;
    --alibaba-gray: #F5F5F5;
    --alibaba-dark-gray: #262626;
    --alibaba-text: #333333;
    --alibaba-light-gray: #FAFAFA;
    --alibaba-border: #E8E8E8;
    
    /* ===== YENİ RENK PALETİ ===== */
    --primary-purple: #8B5CF6;
    --primary-orange: <?php echo e($primaryColor); ?>;
    --primary-blue: <?php echo e($accentColor); ?>;
    --primary-green: <?php echo e($successColor); ?>;
    --primary-pink: #EC4899;
    --dark-bg: #1F2937;
    --light-bg: #F9FAFB;
    --border-color: #E5E7EB;
    --text-primary: #111827;
    --text-secondary: #6B7280;
    
    /* ===== TİPOGRAFİ ===== */
    --font-primary: '<?php echo e($primaryFont); ?>', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    --line-height: <?php echo e($lineHeight); ?>;
    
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

<?php /**PATH C:\xampp\htdocs\ticaret\resources\views/partials/theme-variables.blade.php ENDPATH**/ ?>