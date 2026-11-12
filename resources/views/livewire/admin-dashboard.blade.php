<div class="admin-page">
    <aside class="sidebar">
        <a href="/admin" class="brand brand-light"><span class="brand-mark">R</span> Renascer's Menu</a>
        <nav>
            <a href="/admin" class="nav-item active"><span>⌂</span> Visão geral</a>
            <a href="{{ route('cardapios') }}" class="nav-item"><span>▦</span> Cardápios</a>
            <a href="/admin" class="nav-item"><span>◫</span> Produtos</a>
            <a href="/admin" class="nav-item"><span>⚙</span> Configurações</a>
        </nav>
    </aside>

    <main class="admin-main">
        <header class="admin-header">
            <div>
                <span class="eyebrow">Painel administrativo</span>
                <h1>Olá, {{ auth()->user()->name }}!</h1>
            </div>
            <div class="header-actions">
                <button type="button" class="theme-toggle" data-theme-toggle aria-pressed="false">Tema escuro</button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-button" type="submit">Sair</button>
                </form>
            </div>
        </header>

        <section class="empty-state">
            <div class="empty-icon">+</div>
            <h2>Seu cardápio digital começa aqui</h2>
            <p>Adicione categorias, produtos e informações do seu estabelecimento para começar.</p>
            <button type="button" class="primary-button">Criar primeiro cardápio</button>
        </section>
    </main>
</div>
