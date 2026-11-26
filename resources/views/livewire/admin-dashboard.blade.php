<div class="admin-page">
    <aside class="sidebar">
        <a href="/admin" class="brand brand-light"><span class="brand-mark">R</span> Renascer's Menu</a>
        <nav>
            <a href="/admin" class="nav-item active"><span>⌂</span> Visão geral</a>
            <a href="{{ route('cardapios') }}" class="nav-item"><span>▦</span> Cardápios</a>
            <a href="{{ route('participantes') }}" class="nav-item"><span>♙</span> Participantes</a>
        </nav>
    </aside>

    <main class="admin-main">
        <header class="admin-header">
            <div>
                <span class="eyebrow">Painel administrativo</span>
                <h1>Olá, {{ auth()->user()->name }}!</h1>
                @if ($isAdmin)
                    <span class="role-badge">Administrador</span>
                @else
                    <span class="role-badge user-badge">Usuário</span>
                @endif
            </div>
            <div class="header-actions">
                <button type="button" class="theme-toggle" data-theme-toggle aria-pressed="false">Tema escuro</button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-button" type="submit">Sair</button>
                </form>
            </div>
        </header>

        @if ($isAdmin)
            <section class="summary-grid" aria-label="Resumo do painel">
                <article class="summary-card">
                    <span class="summary-icon">▦</span>
                    <div><span>Pratos no cardápio</span><strong>{{ $dishCount }}</strong></div>
                </article>
                <article class="summary-card">
                    <span class="summary-icon">★</span>
                    <div><span>Avaliações</span><strong>{{ $reviews->count() }}</strong></div>
                </article>
                <article class="summary-card">
                    <span class="summary-icon">✓</span>
                    <div><span>Pedidos</span><strong>{{ $orders->count() }}</strong></div>
                </article>
            </section>

            <section class="dashboard-grid">
                <form wire:submit="{{ $editingDishId ? 'updateDish' : 'addDish' }}" class="dish-form">
                    <div class="panel-heading">
                        <div>
                            <span class="panel-kicker">Cardápio</span>
                            <h2>{{ $editingDishId ? 'Editar comida' : 'Adicionar nova comida' }}</h2>
                        </div>
                        <span class="panel-icon">+</span>
                    </div>
                    <div class="form-row">
                        <label>Nome<input type="text" wire:model="name" placeholder="Nome do prato"></label>
                        <label>Origem<input type="text" wire:model="origin" placeholder="Ex.: Brasil"></label>
                    </div>
                    <label>Descrição<textarea wire:model="description" rows="3" placeholder="Descreva os ingredientes ou o prato"></textarea></label>
                    <div class="form-row">
                        <label>Preço (R$)<input type="number" step="0.01" wire:model="price" placeholder="0,00"></label>
                        <label>Foto da comida
                            <input type="file" wire:model="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        </label>
                    </div>
                    @error('image') <span class="field-error">{{ $message }}</span> @enderror
                    @if ($image)
                        <img class="dish-upload-preview" src="{{ $image->temporaryUrl() }}" alt="Prévia da foto da comida">
                    @endif
                    <div class="form-actions">
                        <button type="submit" class="primary-button">{{ $editingDishId ? 'Salvar alterações' : 'Adicionar ao cardápio' }}</button>
                        @if ($editingDishId)
                            <button type="button" class="secondary-button" wire:click="cancelEdit">Cancelar</button>
                        @endif
                    </div>
                </form>

                <section class="admin-panel">
                    <div class="panel-heading">
                        <div>
                            <span class="panel-kicker">Feedback</span>
                            <h2>Avaliações dos usuários</h2>
                        </div>
                        <span class="panel-count">{{ $reviews->count() }}</span>
                    </div>
                    <div class="activity-list">
                        @forelse ($reviews as $review)
                            <article class="activity-item">
                                <div class="activity-avatar">{{ strtoupper(substr($review->user->name, 0, 1)) }}</div>
                                <div>
                                    <strong>{{ $review->user->name }}</strong>
                                    <span>{{ $review->dish->name }} · <b>{{ $review->rating }}/5 ★</b></span>
                                    <p>{{ $review->comment ?: 'Sem comentário.' }}</p>
                                </div>
                            </article>
                        @empty
                            <p class="empty-list">Nenhuma avaliação recebida.</p>
                        @endforelse
                    </div>
                </section>
            </section>

            <section class="admin-panel dishes-manager">
                <div class="panel-heading">
                    <div>
                        <span class="panel-kicker">Gerenciar</span>
                        <h2>Comidas do cardápio</h2>
                    </div>
                    <span class="panel-count">{{ $dishCount }}</span>
                </div>
                <div class="dish-manager-list">
                    @forelse ($dishes as $dish)
                        <article class="dish-manager-item {{ $editingDishId === $dish->id ? 'editing' : '' }}">
                            <img
                                src="{{ $dish->image ? (str_starts_with($dish->image, '/images/') ? asset($dish->image) : asset('storage/' . $dish->image)) : asset('images/butter-chicken.jpg') }}"
                                alt="{{ $dish->name }}"
                            >
                            <div class="dish-manager-copy">
                                <strong>{{ $dish->name }}</strong>
                                <span>{{ $dish->origin ?: 'Origem não informada' }}</span>
                                <b>R$ {{ number_format($dish->price, 2, ',', '.') }}</b>
                            </div>
                            <div class="dish-manager-actions">
                                <button type="button" class="secondary-button" wire:click="startEdit({{ $dish->id }})">Editar</button>
                                <button type="button" class="danger-button" wire:confirm="Excluir esta comida do cardápio?" wire:click="deleteDish({{ $dish->id }})">Excluir</button>
                            </div>
                        </article>
                    @empty
                        <p class="empty-list">Nenhuma comida cadastrada.</p>
                    @endforelse
                </div>
            </section>

            <section class="admin-panel">
                <div class="panel-heading">
                    <div>
                        <span class="panel-kicker">Operações</span>
                        <h2>Pedidos recebidos</h2>
                    </div>
                    <span class="panel-count">{{ $orders->count() }}</span>
                </div>
                <div class="activity-list order-list">
                    @forelse ($orders as $order)
                        <article class="activity-item">
                            <div class="activity-avatar">#</div>
                            <div>
                                <strong>{{ $order->user->name }}</strong>
                                <span>{{ $order->dish->name }} · Quantidade: {{ $order->quantity }}</span>
                            </div>
                            <div class="order-actions">
                                <span class="status-badge {{ $order->status === 'delivered' ? 'delivered' : '' }}">
                                    {{ $order->status === 'delivered' ? 'Entregue' : 'Pendente' }}
                                </span>
                                @if ($order->status !== 'delivered')
                                    <button type="button" class="delivery-button" wire:click="confirmDelivery({{ $order->id }})">Confirmar entrega</button>
                                @endif
                            </div>
                        </article>
                    @empty
                        <p class="empty-list">Nenhum pedido realizado.</p>
                    @endforelse
                </div>
            </section>
        @else
            <section class="user-dashboard">
                <h2>Bem-vindo ao cardápio</h2>
                <p>Faça avaliações e pedidos diretamente pela página de cardápios.</p>
                <a href="{{ route('cardapios') }}" class="primary-button dashboard-link">Abrir cardápio</a>

                <div class="admin-panel">
                    <h3>Meus pedidos</h3>
                    @forelse ($orders as $order)
                        <article class="activity-item">
                            <strong>{{ $order->dish->name }}</strong>
                            <span>Quantidade: {{ $order->quantity }} · {{ $order->status === 'delivered' ? 'Entregue' : 'Pendente' }}</span>
                        </article>
                    @empty
                        <p>Você ainda não fez pedidos.</p>
                    @endforelse
                </div>
            </section>
        @endif
    </main>
</div>
