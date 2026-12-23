@php $turnstileActive = config('services.turnstile.key') && !app()->environment('local'); @endphp

<x-filament-panels::page.simple>
    @if (filament()->hasLogin())
        <x-slot name="subheading">
            {{ __('filament-panels::pages/auth/register.actions.login.before') }}
            {{ $this->loginAction }}
        </x-slot>
    @endif

    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_REGISTER_FORM_BEFORE, scopes: $this->getRenderHookScopes()) }}

    <x-filament-panels::form id="form" wire:submit="register">
        {{ $this->form }}

        @if($turnstileActive)
        <div wire:ignore>
            <div
                class="cf-turnstile"
                data-sitekey="{{ config('services.turnstile.key') }}"
                data-callback="plackoTsRegister"
                data-expired-callback="plackoTsExpired"
                data-theme="light"
            ></div>
        </div>
        @endif

        <x-filament-panels::form.actions
            :actions="$this->getCachedFormActions()"
            :full-width="$this->hasFullWidthFormActions()"
        />
    </x-filament-panels::form>

    {{-- Google gumb --}}
    <div style="margin-top: 1rem;">
        <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.75rem;">
            <div style="flex:1; height:1px; background:#e5e7eb;"></div>
            <span style="font-size:0.75rem; color:#6b7280;">ili</span>
            <div style="flex:1; height:1px; background:#e5e7eb;"></div>
        </div>
        @if (\App\Support\AppleLogin::enabled() && ! \App\Support\Aplikacija::android())
        {{-- Sign in with Apple (App Store 4.8). iPhone aplikacija presretne /auth/apple i otvori Appleovu prijavu nativno. --}}
        <a href="{{ route('apple.redirect') }}" data-apple-prijava
           style="display:flex; align-items:center; justify-content:center; gap:0.625rem;
                  width:100%; padding:0.625rem 1rem; margin-bottom:0.625rem; border:1px solid #000; border-radius:0.5rem;
                  background:#000; color:#fff; font-size:0.875rem; font-weight:500; text-decoration:none;">
            <svg width="16" height="18" viewBox="0 0 814 1000" fill="#fff" aria-hidden="true"><path d="M788 341c-6 4-103 59-103 181 0 141 124 191 128 192-1 3-20 68-65 135-41 58-83 117-149 117s-83-38-159-38c-74 0-100 39-160 39s-102-55-150-122C74 767 25 641 25 521c0-193 125-295 249-295 66 0 121 43 162 43 40 0 102-46 177-46 29 0 132 3 200 99zM554 159c31-37 53-88 53-139 0-7-1-14-2-20-50 2-110 34-146 76-28 32-55 83-55 135 0 8 1 16 2 18 3 1 9 2 14 2 45 0 101-30 134-72z"/></svg>
            Registriraj se s Apple
        </a>
        @endif
        <a href="{{ route('google.redirect') }}"
           style="display:flex; align-items:center; justify-content:center; gap:0.625rem;
                  width:100%; padding:0.625rem 1rem; border:1px solid #d1d5db; border-radius:0.5rem;
                  background:#fff; color:#374151; font-size:0.875rem; font-weight:500;
                  text-decoration:none; transition:background 0.15s;"
           onmouseover="this.style.background='#f9fafb'"
           onmouseout="this.style.background='#fff'">
            <svg width="18" height="18" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
            </svg>
            Registriraj se s Google
        </a>
    </div>

    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_REGISTER_FORM_AFTER, scopes: $this->getRenderHookScopes()) }}
</x-filament-panels::page.simple>

@if($turnstileActive)
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<script>
    window._tsToken = null;

    function plackoTsRegister(token) {
        window._tsToken = token;
        @this.set('turnstileToken', token);
    }

    function plackoTsExpired() {
        window._tsToken = null;
        @this.set('turnstileToken', '');
    }

    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('form');
        if (!form) return;
        form.addEventListener('submit', function (e) {
            if (!window._tsToken) {
                e.preventDefault();
                e.stopImmediatePropagation();
            }
        }, true);
    });
</script>
@endif
