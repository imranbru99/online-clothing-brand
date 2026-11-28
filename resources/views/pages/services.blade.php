@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Northloom runs essentials drops, limited capsules, wholesale capsules, studio fittings, custom embroidery, and returns / exchanges across the US with Denver pickup.</p>
        <div class="grid-3">
            @foreach([
                ['limited-drops','Limited Drops','https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1600&q=80'],
                ['essentials-restocks','Essentials Restocks','https://images.unsplash.com/photo-1489987707025-941f724b4d3e?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-capsules','Wholesale Capsules','https://images.unsplash.com/photo-1558171813-4c088753af8f?auto=format&fit=crop&w=1600&q=80'],
                ['studio-fittings','Studio Fittings','https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=1600&q=80'],
                ['custom-embroidery','Custom Embroidery','https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1600&q=80'],
                ['returns-exchanges','Returns & Exchanges','https://images.unsplash.com/photo-1467043237213-65f2da53396f?auto=format&fit=crop&w=1600&q=80'],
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
