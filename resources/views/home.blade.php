<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Cardápio - Cardápio digital para seu negócio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    <header class="site-header">
        <a class="brand" href="/" aria-label="Meu Cardápio">
            <span class="brand-mark">M</span>
            <span>meu <strong>cardápio</strong></span>
        </a>
        <span class="header-note">Cardápios digitais feitos para vender mais</span>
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