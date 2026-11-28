@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Keepshelf curates gifts, offers custom wrapping and corporate trays, builds occasion baskets, and supports local maker pop-ups across Asheville.</p>
        <div class="grid-3">
            @foreach([
                ['custom-wrapping','Custom Wrapping','https://images.unsplash.com/photo-1513885535751-8b9238bd345a?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-trays','Corporate Gift Trays','https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1600&q=80'],
                ['occasion-basket','Occasion Basket','https://images.unsplash.com/photo-1607345366928-199ea26cfe3e?auto=format&fit=crop&w=1600&q=80'],
                ['gift-registry','Gift Registry Desk','https://images.unsplash.com/photo-1512909006721-3d6018887383?auto=format&fit=crop&w=1600&q=80'],
                ['ship-ready-pack','Ship-Ready Packing','https://images.unsplash.com/photo-1481391319762-47dff72954d9?auto=format&fit=crop&w=1600&q=80'],
                ['maker-popup','Maker Pop-Up Support','https://images.unsplash.com/photo-1513201099705-a9746e1e201f?auto=format&fit=crop&w=1600&q=80'],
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
