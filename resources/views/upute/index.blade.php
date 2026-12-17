@extends('layouts.blog', [
    'title' => 'Upute za korištenje plačko.app',
    'description' => 'Upute za plačko.app korak po korak: računi, ponude, klijenti, pretplate, fiskalizacija, eRačun, radni i putni nalozi, skladište, PO-SD i postavke.',
    'nav' => 'upute',
])

@section('content')
    <span class="page-eyebrow">Upute</span>
    <h1 class="page-title">Upute za korištenje plačko.app</h1>
    <p class="page-sub">Za svaku stavku izbornika: čemu služi i kako se koristi, korak po korak. Iste upute su i u aplikaciji, pod <strong>Pomoć i podrška</strong>.</p>

    <div style="margin-top:32px;">
        @include('upute.sadrzaj', ['dodatno' => ['fina-certifikat' => 'Certifikat za fiskalizaciju (FINA)', 'eracun-fina' => 'eRačun preko FINA-e']])

        <p class="upute-grupa" data-upute-grupa style="font-size:.75rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; color:#2ba99b; margin:2rem 0 .75rem;">FINA, fiskalizacija i eRačun</p>
        @include('upute.fina')
    </div>

    <div style="margin-top:40px; padding:28px; border-radius:16px; background:#e6f6f4; text-align:center;">
        <p style="font-weight:700; font-size:1.15rem; margin-bottom:8px;">Isprobajte plačko.app besplatno</p>
        <p style="color:#4b5563; margin-bottom:16px;">Starter paket je besplatan zauvijek: računi, ponude, fiskalizacija, eRačun i PO-SD za jednu tvrtku.</p>
        <a href="/admin/register" class="btn-nav-solid" style="display:inline-block;">Regaj se</a>
    </div>
@endsection
