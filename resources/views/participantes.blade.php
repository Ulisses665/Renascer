<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participantes - Renascer's Menu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        if (localStorage.getItem('renascers-menu-theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <a class="brand" href="/" aria-label="Renascer's Menu">
            <span class="brand-mark">R</span>
            <span>Renascer's <strong>Menu</strong></span>
        </a>
        <nav class="header-actions">
            <a class="header-link" href="/">Início</a>
            <a class="header-link" href="{{ route('cardapios') }}">Cardápios</a>
            <button type="button" class="theme-toggle" data-theme-toggle aria-pressed="false">Tema escuro</button>
        </nav>
    </header>

    <main class="participants-page">
        <a class="secondary-button participants-back" href="/">← Voltar ao menu principal</a>
        <section class="participants-intro">
            <span class="eyebrow">Equipe do projeto</span>
            <h1>Participantes e colaboradores</h1>
            <p>Pessoas que contribuíram para a construção do Renascer's Menu.</p>
        </section>

        <section class="participants-grid" aria-label="Participantes do projeto">
            <article class="participant-card">
                <div class="participant-avatar">MU</div>
                <div>
                    <span class="participant-role">Colaborador</span>
                    <h2>Marcos Ulisses</h2>
                </div>
            </article>
            <article class="participant-card">
                <div class="participant-avatar">BG</div>
                <div>
                    <span class="participant-role">Colaboradora</span>
                    <h2>Bianca Gabrielly</h2>
                </div>
            </article>
            <article class="participant-card">
                <div class="participant-avatar">ES</div>
                <div>
                    <span class="participant-role">Colaboradora</span>
                    <h2>Eloá Soares</h2>
                </div>
            </article>
        </section>
    </main>
</body>
</html>
