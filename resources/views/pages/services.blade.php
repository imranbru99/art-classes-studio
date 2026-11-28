@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clayridge Studio offers ceramics wheel classes, drawing foundations, painting intensives, open-studio memberships, private workshops, and commission consults across Seattle and the Eastside.</p>
        <div class="grid-3">
            @foreach([
                ['ceramics-class','Ceramics Class','https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=1600&q=80'],
                ['drawing-foundations','Drawing Foundations','https://images.unsplash.com/photo-1460661419401-ecce6199ca7e?auto=format&fit=crop&w=1600&q=80'],
                ['painting-intensive','Painting Intensive','https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?auto=format&fit=crop&w=1600&q=80'],
                ['open-studio-membership','Open Studio Membership','https://images.unsplash.com/photo-1541961017774-22349e4a1262?auto=format&fit=crop&w=1600&q=80'],
                ['private-workshop','Private Workshop','https://images.unsplash.com/photo-1499781350541-7783f73d0fa0?auto=format&fit=crop&w=1600&q=80'],
                ['commission-consult','Commission Consult','https://images.unsplash.com/photo-1605721915401-679a07e1b5b4?auto=format&fit=crop&w=1600&q=80'],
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
