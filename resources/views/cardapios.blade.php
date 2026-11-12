<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápios do mundo - Renascer's Menu</title>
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
            <button type="button" class="theme-toggle" data-theme-toggle aria-pressed="false">Tema escuro</button>
        </nav>
    </header>

    <main class="menu-page">
        <section class="menu-intro">
            <span class="eyebrow">Sabores sem fronteiras</span>
            <h1>Uma viagem pelo mundo, à mesa.</h1>
            <p>Descubra pratos marcantes de diferentes culturas — da tradição italiana aos sabores do Japão, México, Brasil e Índia.</p>
        </section>

        <section class="dish-grid" aria-label="Pratos internacionais">
            <article class="dish-card featured-dish">
                <img class="dish-image" src="{{ asset('images/carbonara.jpg') }}" alt="Prato de spaghetti alla carbonara" loading="lazy" decoding="async">
                <div class="dish-copy">
                    <span class="dish-origin">🇮🇹 Itália · Roma</span>
                    <h2>Spaghetti alla Carbonara</h2>
                    <p>Massa envolvida em ovos, pecorino romano, guanciale e pimenta-do-reino.</p>
                    <strong class="dish-price">R$ 34,90</strong>
                </div>
            </article>
            <article class="dish-card">
                <img class="dish-image" src="{{ asset('images/pizza-margherita.jpg') }}" alt="Pizza Margherita com tomate, mozzarella e manjericão" loading="lazy" decoding="async">
                <div class="dish-copy">
                    <span class="dish-origin">🇮🇹 Itália · Nápoles</span>
                    <h2>Pizza Margherita</h2>
                    <p>Massa artesanal, molho de tomate, mozzarella fresca e manjericão.</p>
                    <strong class="dish-price">R$ 32,90</strong>
                </div>
            </article>
            <article class="dish-card">
                <img class="dish-image" src="{{ asset('images/gyoza.jpg') }}" alt="Gyozas douradas servidas em um prato" loading="lazy" decoding="async">
                <div class="dish-copy">
                    <span class="dish-origin">🇯🇵 Japão · Tóquio</span>
                    <h2>Gyoza</h2>
                    <p>Pastéis dourados recheados com carne suína, repolho e gengibre.</p>
                    <strong class="dish-price">R$ 22,90</strong>
                </div>
            </article>
            <article class="dish-card">
                <img class="dish-image" src="{{ asset('images/tacos.jpg') }}" alt="Tacos mexicanos com recheio e acompanhamentos" loading="lazy" decoding="async">
                <div class="dish-copy">
                    <span class="dish-origin">🇲🇽 México · Puebla</span>
                    <h2>Tacos al Pastor</h2>
                    <p>Tortilhas de milho com carne marinada, abacaxi, cebola e coentro.</p>
                    <strong class="dish-price">R$ 27,90</strong>
                </div>
            </article>
            <article class="dish-card">
                <img class="dish-image" src="{{ asset('images/pao-de-queijo.jpg') }}" alt="Pãezinhos de queijo brasileiros recém-assados" loading="lazy" decoding="async">
                <div class="dish-copy">
                    <span class="dish-origin">🇧🇷 Brasil · Minas Gerais</span>
                    <h2>Pão de Queijo</h2>
                    <p>Porção de pãezinhos quentinhos, feitos com queijo artesanal mineiro.</p>
                    <strong class="dish-price">R$ 12,90</strong>
                </div>
            </article>
            <article class="dish-card">
                <img class="dish-image" src="{{ asset('images/butter-chicken.jpg') }}" alt="Butter chicken indiano com molho cremoso e arroz" loading="lazy" decoding="async">
                <div class="dish-copy">
                    <span class="dish-origin">🇮🇳 Índia · Nova Délhi</span>
                    <h2>Butter Chicken</h2>
                    <p>Frango macio em molho cremoso de tomate e especiarias, com arroz basmati.</p>
                    <strong class="dish-price">R$ 34,90</strong>
                </div>
            </article>
        </section>
    </main>
</body>
</html>
