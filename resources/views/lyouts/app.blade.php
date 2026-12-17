<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="dark">
    <title>@yield('title', 'Product Console') | BIOS Product System</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="bios-shell">
        <header class="bios-header">
            <a class="bios-brand" href="{{ route('products.index') }}">
                <span class="bios-mark">BIOS</span>
                <span class="bios-brand-copy">
                    <strong>PRODUCT SYSTEM</strong>
                    <small>WEB2 // TIT12-18</small>
                </span>
            </a>
            <div class="system-state"><span class="status-light"></span>SYSTEM READY</div>
        </header>

        <nav class="bios-nav" aria-label="เมนูหลัก">
            <a href="{{ route('products.index') }}" @if (request()->routeIs('home', 'products.index')) aria-current="page" @endif>
                <span class="nav-index">01</span> รายการสินค้า
            </a>
            <a href="{{ route('products.create') }}" @if (request()->routeIs('products.create')) aria-current="page" @endif>
                <span class="nav-index">02</span> เพิ่มสินค้า
            </a>
            <span class="nav-hint">[ F1 ] HELP&nbsp;&nbsp; [ ESC ] BACK</span>
        </nav>

        <main class="bios-main">
            <section class="bios-window">
                <div class="window-titlebar">
                    <span>PRODUCT MANAGEMENT // @yield('title', 'SYSTEM')</span>
                    <span class="window-controls">_ &nbsp; □ &nbsp; ×</span>
                </div>
                <div class="bios-content">
                    @yield('content')
                </div>
            </section>
        </main>

        <footer class="bios-footer">
            <span>BIOS PRODUCT SYSTEM <span class="footer-divider">|</span> LOCAL MODE</span>
            <span>STATUS: <strong>READY</strong></span>
        </footer>
    </div>
</body>
</html>
