@extends('layouts.app')

@section('content')
<div class="container">
    {{-- HEADER --}}
    <div class="text-center mb-5">
        <h1 class="fw-bold display-5">Tutti gli Articoli 📚</h1>
        <p class="text-muted">Sfoglia gli ultimi articoli del blog — immagini casuali generate da <strong>Picsum</strong>.</p>
        <hr class="w-25 mx-auto" style="border-top: 3px solid #6f42c1;">
    </div>

    {{-- GRIGLIA ARTICOLI --}}
    <div class="row g-4">
        @foreach($articles as $article)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 article-card">
                    
                    {{-- IMMAGINE CON EFFETTO HOVER --}}
                    <div class="overflow-hidden">
                        {{-- Immagine casuale da Picsum --}}
                        <img 
                            src="https://picsum.photos/seed/{{ $article['id'] }}{{ rand(1,100) }}/400/250" 
                            class="card-img-top article-img" 
                            alt="Immagine articolo">
                    </div>

                    {{-- CONTENUTO --}}
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">{{ $article['title'] }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($article['content'], 120) }}</p>

                        <div class="mt-auto">
                            <a href="{{ route('articles.show', $article['id']) }}" class="btn btn-outline-primary w-100">
                                Leggi di più →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- STILE PERSONALIZZATO --}}
<style>
    .article-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 12px;
    }

    .article-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .article-img {
        height: 230px;
        width: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
    }

    .article-card:hover .article-img {
        transform: scale(1.1);
    }
</style>
@endsection
