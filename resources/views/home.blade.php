<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Renascer's Menu - Cardápio digital para seu negócio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        if (localStorage.getItem('renascers-menu-theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('login') }}" aria-label="Renascer's Menu">
            <span class="brand-mark">R</span>
            <span>Renascer's <strong>Menu</strong></span>
        </a>
        <nav class="header-actions">
            <a class="header-link" href="{{ route('cardapios') }}">Cardápios</a>
            <a class="header-link" href="{{ route('participantes') }}">Participantes</a>
            <button type="button" class="theme-toggle" data-theme-toggle aria-pressed="false">Tema escuro</button>
        </nav>
    </header>

    <main class="hero">
        <section class="hero-copy">
            <span class="eyebrow">A solução completa para restaurantes</span>
            <h1>Seu cardápio sempre disponível, onde seu cliente estiver.</h1>
            <p class="hero-text">Organize seus produtos, compartilhe seu cardápio por QR Code ou link e ofereça uma experiência simples, rápida e bonita aos seus clientes.</p>

            <div class="benefits">
                <div><span>01</span><strong>Atualização fácil</strong><p>Altere preços e produtos em poucos cliques.</p></div>
                <div><span>02</span><strong>Visual profissional</strong><p>Uma apresentação moderna que valoriza sua marca.</p></div>
                <div><span>03</span><strong>Acesso de qualquer lugar</strong><p>Seu cliente encontra seu cardápio pelo celular.</p></div>
            </div>
        </section>

        <aside class="auth-panel">
            <div class="auth-heading">
                <span>Acesse sua conta</span>
                <h2>Comece agora</h2>
            </div>
            @livewire('auth-card')
        </aside>
    </main>

    @livewireScripts
</body>
</html>