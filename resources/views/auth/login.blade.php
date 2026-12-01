<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#7c3aed">
    <title>Sign in | Syazna OS</title>
    @vite('resources/css/app.css')
    <script>
        (() => {
            const themeKey = 'theme';
            const media = window.matchMedia('(prefers-color-scheme: dark)');
            const applyTheme = () => {
                const theme = localStorage.getItem(themeKey) || 'system';
                const isDark = theme === 'dark' || (theme === 'system' && media.matches);

                document.documentElement.classList.toggle('dark', isDark);
                document.querySelector('[data-theme-toggle]')?.setAttribute('aria-pressed', String(isDark));
            };

            applyTheme();

            document.addEventListener('DOMContentLoaded', () => {
                document.querySelector('[data-theme-toggle]')?.addEventListener('click', () => {
                    const isDark = document.documentElement.classList.contains('dark');

                    localStorage.setItem(themeKey, isDark ? 'light' : 'dark');
                    applyTheme();
                });
            });

            media.addEventListener('change', () => {
                if ((localStorage.getItem(themeKey) || 'system') === 'system') {
                    applyTheme();
                }
            });
        })();
    </script>
</head>
<body class="sso-auth-page">
<main class="sso-auth-layout">
    <section class="sso-brand-panel" aria-label="Syazna OS">
        <div class="sso-brand-lockup">
            <span class="sso-brand-mark" aria-hidden="true">S</span>
            <span>Syazna OS</span>
        </div>

        <div class="sso-brand-story">
            <span class="sso-brand-badge">
                <span class="sso-brand-badge-dot" aria-hidden="true"></span>
                Centralized access for Syazna services
            </span>
            <h2 class="sso-brand-headline">One account.<br>Every Syazna service.</h2>
            <p class="sso-brand-description">
                Sign in once to securely access the Syazna services available to your account.
            </p>
        </div>

        <footer class="sso-brand-footer">
            &copy; {{ date('Y') }} Syazna OS. All rights reserved.
        </footer>
    </section>

    <section class="sso-login-panel" aria-labelledby="login-title">
        <header class="sso-login-header">
            <div class="sso-brand-lockup sso-mobile-brand">
                <span class="sso-brand-mark" aria-hidden="true">S</span>
                <span>Syazna OS</span>
            </div>

            <div class="sso-login-controls">
                <span class="sso-secure-label">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3 19 6v5c0 4.4-2.8 8.3-7 10-4.2-1.7-7-5.6-7-10V6l7-3Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m9 12 2 2 4-4" />
                    </svg>
                    Secure sign-in
                </span>
                <button class="sso-theme-toggle" type="button" data-theme-toggle aria-label="Toggle theme" title="Toggle theme" aria-pressed="false">
                    <svg class="sso-theme-icon-moon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.3 15.4A8.5 8.5 0 0 1 8.6 3.7 8.8 8.8 0 1 0 20.3 15.4Z" />
                    </svg>
                    <svg class="sso-theme-icon-sun" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="12" cy="12" r="4" stroke-width="1.8" />
                        <path stroke-linecap="round" stroke-width="1.8" d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" />
                    </svg>
                </button>
            </div>
        </header>

        <div class="sso-login-content">
            <p class="sso-login-eyebrow">Syazna single sign-on</p>
            <h1 class="sso-login-title" id="login-title">Sign in to Syazna OS</h1>
            <p class="sso-login-subtitle">Use your Syazna account to securely access the services available to you.</p>

            @if ($status)
                <p class="sso-form-message sso-form-message--status" role="status">{{ $status }}</p>
            @endif

            <form class="sso-login-form" method="post" action="{{ route('identity.login.store', absolute: false) }}">
                @csrf
                <div class="sso-form-field">
                    <label for="email">Email address</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        placeholder="you@company.com"
                        aria-describedby="{{ $errors->has('email') ? 'email-error' : '' }}"
                        required
                        autofocus
                    >
                    @error('email')
                        <p class="sso-field-error" id="email-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sso-form-field">
                    <label for="password">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        aria-describedby="{{ $errors->has('password') ? 'password-error' : '' }}"
                        required
                    >
                    @error('password')
                        <p class="sso-field-error" id="password-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <label class="sso-remember" for="remember">
                    <input id="remember" name="remember" type="checkbox" value="1">
                    <span>Remember me</span>
                </label>

                <button class="sso-submit" type="submit">
                    <span>Sign in</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6" />
                    </svg>
                </button>
            </form>

            <p class="sso-login-note">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3 19 6v5c0 4.4-2.8 8.3-7 10-4.2-1.7-7-5.6-7-10V6l7-3Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m9 12 2 2 4-4" />
                </svg>
                Your Syazna account is protected with secure, centralized authentication.
            </p>
        </div>

        <footer class="sso-login-footer">
            &copy; {{ date('Y') }} Syazna OS
        </footer>
    </section>
</main>
</body>
</html>
