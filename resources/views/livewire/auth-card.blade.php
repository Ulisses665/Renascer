<div class="auth-card">
    <div class="auth-tabs" role="tablist">
        <button type="button" wire:click="showLogin" class="{{ $mode === 'login' ? 'active' : '' }}">Entrar</button>
        <button type="button" wire:click="showRegister" class="{{ $mode === 'register' ? 'active' : '' }}">Criar conta</button>
    </div>

    @if ($mode === 'login')
        <form wire:submit="login" class="auth-form">
            <div>
                <label for="login-email">E-mail</label>
                <input id="login-email" type="email" wire:model="email" placeholder="voce@empresa.com" autocomplete="email">
                @error('email') <span class="field-error">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="login-password">Senha</label>
                <div class="password-field">
                    <input id="login-password" type="password" wire:model="password" placeholder="Sua senha" autocomplete="current-password">
                    <button type="button" class="password-toggle" data-password-toggle="login-password" aria-label="Mostrar senha" aria-pressed="false">Mostrar</button>
                </div>
                @error('password') <span class="field-error">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="primary-button" wire:loading.attr="disabled">
                <span wire:loading.remove>Entrar no painel</span>
                <span wire:loading>Entrando...</span>
            </button>
        </form>
    @else
        <form wire:submit="register" class="auth-form">
            <div>
                <label for="register-name">Nome</label>
                <input id="register-name" type="text" wire:model="name" placeholder="Seu nome" autocomplete="name">
                @error('name') <span class="field-error">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="register-email">E-mail</label>
                <input id="register-email" type="email" wire:model="email" placeholder="voce@empresa.com" autocomplete="email">
                @error('email') <span class="field-error">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="register-password">Senha</label>
                <input id="register-password" type="password" wire:model="password" placeholder="Mínimo 8 caracteres" autocomplete="new-password">
                @error('password') <span class="field-error">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="register-confirmation">Confirmar senha</label>
                <input id="register-confirmation" type="password" wire:model="password_confirmation" placeholder="Repita sua senha" autocomplete="new-password">
            </div>
            <button type="submit" class="primary-button" wire:loading.attr="disabled">
                <span wire:loading.remove>Criar minha conta</span>
                <span wire:loading>Criando conta...</span>
            </button>
        </form>
    @endif
</div>
