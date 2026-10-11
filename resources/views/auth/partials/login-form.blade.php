<h2 id="login-title" class="login-form-title">Bem-vindo de volta</h2>
<p class="login-form-intro">Introduza os seus dados para aceder ao sistema.</p>

@if ($errors->any())
    <div class="login-error" role="alert">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v6m0 3v1"/></svg>
        <span>{{ $errors->first() }}</span>
    </div>
@endif

<form method="POST" action="{{ route('login.attempt') }}" class="login-form">
    @csrf
    <div>
        <label for="email" class="login-field-label">E-mail institucional</label>
        <div class="login-field-wrap">
            <svg class="login-field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/></svg>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="username" autocapitalize="none" spellcheck="false" placeholder="exemplo@email.com" class="login-input" @error('email') aria-invalid="true" @enderror>
        </div>
    </div>
    <div>
        <label for="password" class="login-field-label">Palavra-passe</label>
        <div class="login-field-wrap">
            <svg class="login-field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
            <input type="password" name="password" id="password" required autocomplete="current-password" placeholder="••••••••" class="login-input login-password">
            <button type="button" id="togglePassword" class="login-password-toggle" aria-label="Mostrar palavra-passe" aria-pressed="false" aria-controls="password">
                <svg data-eye-open viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg data-eye-closed hidden viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="m3 3 18 18M10.6 5.1 12 5c6 0 10 7 10 7a19 19 0 0 1-4 4M6.6 6.6A21 21 0 0 0 2 12s4 7 10 7a13 13 0 0 0 5.4-1.4M10 10a3 3 0 0 0 4 4"/></svg>
            </button>
        </div>
    </div>
    <label class="login-remember"><input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>Lembrar-me</label>
    <button type="submit" class="login-submit">Entrar<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></button>
</form>
