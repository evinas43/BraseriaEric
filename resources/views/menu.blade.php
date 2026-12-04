@extends('layouts.app')

@section('title', 'Carta')

@section('content')
<h1>La nostra carta</h1>

<p>
    @foreach ($categories as $category)
    <a href="#categoria-{{ $category->id }}">{{ $category->name }}</a>@if (! $loop->last) · @endif
    @endforeach
</p>

@forelse ($categories as $category)
<section class="card" id="categoria-{{ $category->id }}">
    <h2>{{ $category->name }}</h2>

    @foreach ($category->dishes as $dish)
    <article class="dish">
        @if ($dish->photo)
        <img src="{{ asset('storage/' . $dish->photo) }}" alt="{{ $dish->name }}">
        @endif

        <div>
            <h3>{{ $dish->name }}</h3>
            <p>{{ $dish->description }}</p>
            @if ($dish->allergens)
            <p class="muted">Al·lèrgens i informació alimentària: {{ $dish->allergens }}</p>
            @endif
        </div>

        <span class="price">{{ $dish->formattedPrice() }}</span>
    </article>
    @endforeach
</section>
@empty
<p>La carta encara no està disponible.</p>
@endforelse

<p class="muted">Si tens alguna al·lèrgia o intolerància, consulta-ho al nostre personal.</p>
@endsection