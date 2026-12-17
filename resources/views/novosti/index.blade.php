@extends('layouts.blog', [
    'title' => $kategorija === 'vodic' ? 'Vodiči za paušaliste i obrtnike' : 'Novosti i vodiči',
    'description' => 'Vodiči za paušalne obrtnike (porez, doprinosi, fiskalizacija, eRačun, sidrene i bazne cijene) i novosti iz plačko.app aplikacije za fakturiranje.',
    'nav' => 'novosti',
    'canonical' => $posts->url($posts->currentPage()),
])

@section('content')
    <span class="page-eyebrow">Novosti i vodiči</span>
    <h1 class="page-title">{{ $kategorija === 'vodic' ? 'Vodiči za obrtnike' : 'Novosti i vodiči' }}</h1>
    <p class="page-sub">Praktični vodiči za paušaliste i male obrtnike — porez, doprinosi, fiskalizacija, eRačun — i sve što je novo u plačko.app.</p>

    <div class="post-filter">
        <a href="{{ route('novosti.index') }}" class="{{ $kategorija === null ? 'on' : '' }}">Sve</a>
        <a href="{{ route('novosti.index', ['kategorija' => 'vodic']) }}" class="{{ $kategorija === 'vodic' ? 'on' : '' }}">Vodiči</a>
        <a href="{{ route('novosti.index', ['kategorija' => 'novosti']) }}" class="{{ $kategorija === 'novosti' ? 'on' : '' }}">Novo u aplikaciji</a>
        <a href="/alati">Besplatni alati →</a>
    </div>

    <div class="post-grid">
        @foreach ($posts as $post)
            <a href="{{ route('novosti.show', $post['slug']) }}" class="post-card">
                <div class="post-meta">
                    <span class="badge badge-{{ $post['kategorija'] }}">{{ \App\Http\Controllers\BlogController::KATEGORIJE[$post['kategorija']] }}</span>
                    <span>{{ \Illuminate\Support\Carbon::parse($post['date'])->format('d.m.Y.') }}</span>
                    <span>·</span>
                    <span>{{ $post['read'] }}</span>
                </div>
                <h2>{{ $post['title'] }}</h2>
                <p>{{ $post['excerpt'] }}</p>
                <span class="post-read-more">Pročitaj više →</span>
            </a>
        @endforeach
    </div>

    @if ($posts->hasPages())
        <nav class="stranice" aria-label="Stranice">
            @if ($posts->onFirstPage())
                <span class="off" aria-hidden="true">‹</span>
            @else
                <a href="{{ $posts->previousPageUrl() }}" rel="prev" aria-label="Prethodna stranica">‹</a>
            @endif
            @foreach (range(1, $posts->lastPage()) as $s)
                @if ($s === $posts->currentPage())
                    <span class="on" aria-current="page">{{ $s }}</span>
                @else
                    <a href="{{ $posts->url($s) }}" aria-label="Stranica {{ $s }}">{{ $s }}</a>
                @endif
            @endforeach
            @if ($posts->hasMorePages())
                <a href="{{ $posts->nextPageUrl() }}" rel="next" aria-label="Sljedeća stranica">›</a>
            @else
                <span class="off" aria-hidden="true">›</span>
            @endif
        </nav>
    @endif

    <section id="faq" class="faq-sekcija" aria-labelledby="faq-naslov">
        <span class="page-eyebrow">FAQ</span>
        <h2 id="faq-naslov">Često postavljana pitanja</h2>
        @include('partials.faq')
    </section>
@endsection
