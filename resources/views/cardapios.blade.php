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
            <a class="header-link" href="{{ route('participantes') }}">Participantes</a>
            <a class="header-link" href="{{ auth()->check() ? '/admin' : route('login') }}">← Voltar ao menu principal</a>
            <button type="button" class="theme-toggle" data-theme-toggle aria-pressed="false">Tema escuro</button>
        </nav>
    </header>

    <main class="menu-page">
        <section class="menu-intro">
            <span class="eyebrow">Sabores sem fronteiras</span>
            <h1>Uma viagem pelo mundo, à mesa.</h1>
            <p>Descubra pratos marcantes de diferentes culturas — da tradição italiana aos sabores do Japão, México, Brasil e Índia.</p>
        </section>

        @if (session('success'))
            <p class="success-message">{{ session('success') }}</p>
        @endif

        <section class="dish-grid" aria-label="Pratos internacionais">
            @foreach ($dishes as $dish)
                <article class="dish-card {{ $loop->first ? 'featured-dish' : '' }}">
                    <img class="dish-image"
                        src="{{ $dish->image ? (str_starts_with($dish->image, '/images/') ? asset($dish->image) : asset('storage/' . $dish->image)) : asset('images/butter-chicken.jpg') }}"
                        alt="{{ $dish->name }}" loading="lazy" decoding="async">
                    <div class="dish-copy">
                        @if ($dish->origin)<span class="dish-origin">{{ $dish->origin }}</span>@endif
                        <h2>{{ $dish->name }}</h2>
                        <p>{{ $dish->description }}</p>
                        <strong class="dish-price">R$ {{ number_format($dish->price, 2, ',', '.') }}</strong>

                        @auth
                            @if (auth()->user()->role !== 'admin')
                                <div class="dish-actions">
                                    <form method="POST" action="/cardapios/orders">
                                        @csrf
                                        <input type="hidden" name="dish_id" value="{{ $dish->id }}">
                                        <label>Quantidade
                                            <input type="number" name="quantity" min="1" max="20" value="1">
                                        </label>
                                        <button type="submit" class="primary-button">Fazer pedido</button>
                                    </form>
                                    <form method="POST" action="/cardapios/reviews" class="review-form">
                                        @csrf
                                        <input type="hidden" name="dish_id" value="{{ $dish->id }}">
                                        <label>Avaliação
                                            <select name="rating">
                                                <option value="5">5 - Excelente</option>
                                                <option value="4">4 - Muito bom</option>
                                                <option value="3">3 - Bom</option>
                                                <option value="2">2 - Regular</option>
                                                <option value="1">1 - Ruim</option>
                                            </select>
                                        </label>
                                        <label>Comentário<textarea name="comment" rows="2"></textarea></label>
                                        <button type="submit" class="secondary-button">Avaliar</button>
                                    </form>
                                </div>
                            @endif
                        @else
                            <a href="/" class="secondary-button dish-login">Entre para avaliar ou pedir</a>
                        @endauth
                    </div>
                </article>
            @endforeach
        </section>
    </main>
</body>
</html>
