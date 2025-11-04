@extends('layouts.app')

@section('content')
<div class="card mb-4 shadow">
    
    <div class="card-header bg-primary text-white">
        <h2>{{ $article['title'] }}</h2>
    </div>
    <div class="card-body">
        <p>{{ $article['content'] }}</p>
    </div>
</div>

<a href="{{ route('articles.index') }}" class="btn btn-secondary mb-4">← Torna agli articoli</a>
@endsection
