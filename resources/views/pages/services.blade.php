@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pinlane offers open bowl, league nights, birthday parties, cosmic bowl, shoe rentals, and pro-shop ball drilling across Milwaukee and south metro.</p>
        <div class="grid-3">
            @foreach([
                ['open-bowl-block','Open Bowl Block','https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80'],
                ['league-night','League Night','https://images.unsplash.com/photo-1578662996442-48f60103fc96?auto=format&fit=crop&w=1600&q=80'],
                ['birthday-party-package','Birthday Party Package','https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?auto=format&fit=crop&w=1600&q=80'],
                ['cosmic-bowl-night','Cosmic Bowl Night','https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?auto=format&fit=crop&w=1600&q=80'],
                ['shoe-rental-set','Shoe Rental Set','https://images.unsplash.com/photo-1545585934-9d0d9d8b0b8a?auto=format&fit=crop&w=1600&q=80'],
                ['ball-drill-pro-shop','Ball Drill / Pro Shop','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
