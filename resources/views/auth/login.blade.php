<x-guest-layout>
<style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        background: #f0ede6 !important;
        min-height: 100vh;
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    .sigap-wrap {
        display: flex;
        width: 900px;
        min-height: 520px;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 40px rgba(0,0,0,0.12);
    }

    /* LEFT */
    .sigap-left {
        width: 55%;
        position: relative;
        background: #b5c4ad;
        overflow: hidden;
    }
    .sigap-left-bg {
        position: absolute;
        inset: 0;
        background: url('https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=900&q=80') center/cover no-repeat;
        filter: saturate(0.45) brightness(0.88);
    }
    .sigap-left-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(150deg, rgba(255,255,255,0.50) 0%, rgba(160,190,150,0.38) 100%);
    }
    .sigap-left-body {
        position: relative;
        z-index: 2;
        padding: 38px 40px;
    }
    .sigap-brand {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 36px;
    }
    .sigap-brand-icon {
        width: 34px; height: 34px;
        background: #2d6a4f;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
    }
    .sigap-brand-name {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1b4332;
        letter-spacing: .05em;
        font-family: 'Figtree', system-ui, sans-serif;
    }
    .sigap-heading {
        font-size: 1.95rem;
        font-weight: 700;
        line-height: 1.25;
        color: #1b3a2d;
        margin-bottom: 16px;
        font-family: 'Figtree', system-ui, sans-serif;
    }
    .sigap-desc {
        font-size: .875rem;
        color: #2d5040;
        line-height: 1.7;
        max-width: 300px;
        font-family: 'Figtree', system-ui, sans-serif;
    }

    /* RIGHT */
    .sigap-right {
        width: 45%;
        background: #fafaf8;
        padding: 48px 44px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .sigap-right h2 {
        font-size: 1.55rem;
        font-weight: 700;
        color: #111;
        margin-bottom: 4px;
        font-family: 'Figtree', system-ui, sans-serif;
    }
    .sigap-subtitle {
        font-size: .85rem;
        color: #888;
        margin-bottom: 28px;
        font-family: 'Figtree', system-ui, sans-serif;
    }

    /* Fields */
    .sigap-field { margin-bottom: 16px; }
    .sigap-label {
        display: block;
        font-size: .8rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
        font-family: 'Figtree', system-ui, sans-serif;
    }
    .sigap-pw-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 5px;
    }
    .sigap-forgot {
        font-size: .78rem;
        color: #2d6a4f;
        text-decoration: none;
        font-weight: 500;
        font-family: 'Figtree', system-ui, sans-serif;
    }
    .sigap-forgot:hover { text-decoration: underline; }

    .sigap-input-wrap { position: relative; }
    .sigap-input-icon {
        position: absolute;
        left: 11px; top: 50%;
        transform: translateY(-50%);
        color: #b8b8b4;
        pointer-events: none;
        display: flex;
    }

    /* Override Tailwind/default input styles */
    .sigap-right input[type="email"],
    .sigap-right input[type="password"],
    .sigap-right input[type="text"] {
        width: 100% !important;
        padding: 10px 38px 10px 34px !important;
        border: 1.5px solid #e0e0db !important;
        border-radius: 10px !important;
        background: #fff !important;
        font-size: .87rem !important;
        color: #222 !important;
        outline: none !important;
        box-shadow: none !important;
        font-family: 'Figtree', system-ui, sans-serif;
        transition: border-color .2s;
    }
    .sigap-right input[type="email"]:focus,
    .sigap-right input[type="password"]:focus,
    .sigap-right input[type="text"]:focus {
        border-color: #2d6a4f !important;
        box-shadow: 0 0 0 3px rgba(45,106,79,.1) !important;
    }
    .sigap-right input::placeholder { color: #c4c4be !important; }

    .sigap-eye-btn {
        position: absolute;
        right: 10px; top: 50%;
        transform: translateY(-50%);
        background: none; border: none;
        cursor: pointer; color: #b8b8b4;
        display: flex; align-items: center; padding: 0;
    }

    /* Remember */
    .sigap-remember {
        display: flex; align-items: center; gap: 8px;
        margin-bottom: 20px;
    }
    .sigap-remember input[type="checkbox"] {
        width: 16px !important; height: 16px !important;
        accent-color: #2d6a4f;
        cursor: pointer;
        padding: 0 !important;
        border-radius: 50% !important;
    }
    .sigap-remember label {
        font-size: .83rem; color: #555;
        cursor: pointer;
        font-family: 'Figtree', system-ui, sans-serif;
    }

    /* Submit */
    .sigap-right .sigap-submit {
        width: 100% !important;
        padding: 12px !important;
        background: #2d6a4f !important;
        color: #fff !important;
        font-size: .92rem !important;
        font-weight: 600 !important;
        border: none !important;
        border-radius: 10px !important;
        cursor: pointer;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px;
        letter-spacing: .04em;
        text-transform: uppercase;
        font-family: 'Figtree', system-ui, sans-serif;
        transition: background .2s;
    }
    .sigap-right .sigap-submit:hover { background: #235c42 !important; }

    /* Divider */
    .sigap-divider {
        border: none;
        border-top: 1px solid #e8e8e3;
        margin: 22px 0 18px;
    }

    /* Contact */
    .sigap-contact { text-align: center; }
    .sigap-contact p {
        font-size: .78rem; color: #aaa;
        margin-bottom: 10px;
        font-family: 'Figtree', system-ui, sans-serif;
    }
    .sigap-contact-btn {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 9px 20px;
        border: 1.5px solid #e0e0db;
        border-radius: 10px;
        background: #fff;
        font-size: .83rem; color: #444; font-weight: 500;
        cursor: pointer; text-decoration: none;
        font-family: 'Figtree', system-ui, sans-serif;
        transition: border-color .2s, background .2s;
    }
    .sigap-contact-btn:hover { border-color: #2d6a4f; background: #f4faf6; }

    .sigap-error {
        font-size: .76rem; color: #dc2626; margin-top: 4px;
        font-family: 'Figtree', system-ui, sans-serif;
    }

    @media (max-width: 700px) {
        .sigap-wrap { flex-direction: column; width: 95%; min-height: auto; }
        .sigap-left, .sigap-right { width: 100%; }
        .sigap-left { min-height: 200px; }
    }
</style>

<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:#f0ede6;padding:24px;">
    <div class="sigap-wrap">

        {{-- LEFT PANEL --}}
        <div class="sigap-left">
            <div class="sigap-left-bg"></div>
            <div class="sigap-left-overlay"></div>
            <div class="sigap-left-body">
                <div class="sigap-brand">
                    <div class="sigap-brand-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="white">
                            <path d="M12 2a5 5 0 0 1 5 5 5 5 0 0 1-1.09 3.09A5 5 0 0 1 19 14.5c0 2.5-1.8 4.5-4.17 4.93L14 21h-4l-.83-1.57C6.8 19 5 17 5 14.5a5 5 0 0 1 3.09-4.41A5 5 0 0 1 7 7a5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3m0 8a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"/>
                        </svg>
                    </div>
                    <span class="sigap-brand-name">SIGAP</span>
                </div>
                <h1 class="sigap-heading">Sistem Informasi Giat<br>Pantau Pasien</h1>
                <p class="sigap-desc">Membangun jembatan kesehatan mental melalui sistem administrasi yang terintegrasi, aman, dan humanis untuk masa depan pelayanan yang lebih baik.</p>
            </div>
        </div>

        {{-- RIGHT PANEL --}}
        <div class="sigap-right">
            <h2>Selamat Datang</h2>
            <p class="sigap-subtitle">Silakan masuk ke akun Anda</p>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="sigap-field">
                    <label class="sigap-label" for="email">Username</label>
                    <div class="sigap-input-wrap">
                        <span class="sigap-input-icon">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </span>
                        <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Masukkan username" />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="sigap-error" />
                </div>

                {{-- Password --}}
                <div class="sigap-field">
                    <div class="sigap-pw-row">
                        <label class="sigap-label" for="password" style="margin-bottom:0">Password</label>
                        @if (Route::has('password.request'))
                            <a class="sigap-forgot" href="{{ route('password.request') }}">Lupa Kata Sandi?</a>
                        @endif
                    </div>
                    <div class="sigap-input-wrap">
                        <span class="sigap-input-icon">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <x-text-input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password" />
                        <button type="button" class="sigap-eye-btn" onclick="sigapTogglePw()">
                            <svg id="sigap-eye" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="sigap-error" />
                </div>

                {{-- Remember --}}
                <div class="sigap-remember">
                    <input id="remember_me" type="checkbox" name="remember">
                    <label for="remember_me">Ingat saya di perangkat ini</label>
                </div>

                {{-- Submit --}}
                <x-primary-button class="sigap-submit">
                    Masuk ke Dashboard
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </x-primary-button>
            </form>

            <hr class="sigap-divider">

            <div class="sigap-contact">
                <p>Mengalami kendala saat login?</p>
                <a href="mailto:admin@sigap.id" class="sigap-contact-btn">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    Hubungi Admin
                </a>
            </div>
        </div>

    </div>
</div>

<script>
function sigapTogglePw() {
    const inp = document.getElementById('password');
    const ico = document.getElementById('sigap-eye');
    if (inp.type === 'password') {
        inp.type = 'text';
        ico.innerHTML = `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>`;
    } else {
        inp.type = 'password';
        ico.innerHTML = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
    }
}
</script>
</x-guest-layout>