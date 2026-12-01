<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="dark">
    <title>@yield('title') – Waresync</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('brand/favicon.svg') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth">
    <section class="art" aria-hidden="true">
        <img src="{{ asset('img/auth-illustration.svg') }}" alt="" width="1021" height="792">
        <p class="cap">Inventory, supply chain and logistics in one platform.</p>
    </section>
    <main class="panel">
        <div class="form-box">
            <a class="brand" href="{{ url('/') }}" aria-label="Waresync home"><x-logo :size="40"/></a>
            @yield('content')
        </div>
    </main>
    <script>
    document.addEventListener('click', e => {
        const b = e.target.closest('[data-toggle]');
        if (!b) return;
        const i = document.getElementById(b.dataset.toggle), show = i.type === 'password';
        i.type = show ? 'text' : 'password';
        b.setAttribute('aria-pressed', show);
        b.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
    </script>
</body>
</html>
