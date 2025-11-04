@extends('layouts.app')

@section('content')
{{-- HERO SECTION --}}
<div class="p-5 mb-4 rounded-3" style="background: linear-gradient(135deg, #6610f2, #6f42c1); color: white;">
  <div class="container py-5 text-center">
    <h1 class="display-4 fw-bold">Benvenuto nel mio Blog Laravel 🎉</h1>
    <p class="lead">Un progetto dimostrativo creato con amore, controller e viste Blade.</p>
    <a href="{{ route('articles.index') }}" class="btn btn-light btn-lg mt-3">Scopri gli articoli</a>
  </div>
</div>

{{-- SEZIONE ARTICOLI IN EVIDENZA --}}
<div class="container mt-5">
  <h2 class="text-center mb-4">Articoli in evidenza</h2>
  <div class="row">
    @foreach($featured as $article)
      <div class="col-md-4 mb-4">
        <div class="card shadow border-0 h-100">
          <img src="{{ $article['image'] }}" class="card-img-top" alt="Immagine articolo">
          <div class="card-body">
            <h5 class="card-title">{{ $article['title'] }}</h5>
            <p class="card-text">{{ $article['excerpt'] }}</p>
            <a href="{{ route('articles.show', $article['id']) }}" class="btn btn-primary">Leggi di più</a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>

{{-- SEZIONE ABOUT --}}
<div class="bg-light mt-5 py-5 text-center">
  <div class="container">
    <h3 class="mb-3">Chi sono 👋</h3>
    <p class="lead">
      Sono Gigi Finizio appassionato di Laravel, PHP e design web moderno.  
      Questo blog è un piccolo esempio per imparare a costruire applicazioni con MVC, viste Blade e controller.
    </p>
  </div>
</div>

{{-- FOOTER --}}
<footer class="text-center text-muted mt-5 mb-3">
  <p>Creato con ❤️ e Laravel — {{ date('Y') }}</p>
</footer>
@endsection
