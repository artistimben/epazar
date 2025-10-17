<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Boztech Epazar')</title>
    <meta name="description" content="@yield('description', 'Türkiye\'nin en büyük B2B e-ticaret platformu. Binlerce satıcı, milyonlarca ürün ile işletmenizi büyütün.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    @yield('styles')
</head>
<body>
    @yield('content')

    <!-- Footer -->
    <div id="footer-container">
        <!-- Footer will be loaded via AJAX -->
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Load footer via AJAX for better performance
        function loadFooter() {
            fetch('/footer-cache.php')
                .then(response => response.text())
                .then(html => {
                    document.getElementById('footer-container').innerHTML = html;
                })
                .catch(error => {
                    console.log('Footer loading failed:', error);
                });
        }
        
        // Load footer when page is ready
        document.addEventListener('DOMContentLoaded', function() {
            loadFooter();
        });
    </script>
    @yield('scripts')
</body>
</html>
