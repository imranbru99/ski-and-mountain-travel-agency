@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Powderlane books multi-resort ski weeks, lodge getaways, backcountry intro packages, family mountain holidays, heli-ski coordination, and corporate ski incentives across the Rockies.</p>
        <div class="grid-3">
            @foreach([
                ['multi-resort-ski-week','Multi-Resort Ski Week','https://images.unsplash.com/photo-1551524559-8af4e6624178?auto=format&fit=crop&w=1600&q=80'],
                ['mountain-lodge-getaway','Mountain Lodge Getaway','https://images.unsplash.com/photo-1605540436563-5bca919a8293?auto=format&fit=crop&w=1600&q=80'],
                ['backcountry-intro-package','Backcountry Intro Package','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
                ['family-mountain-holiday','Family Mountain Holiday','https://images.unsplash.com/photo-1504280390367-361c6d9f38f0?auto=format&fit=crop&w=1600&q=80'],
                ['heli-ski-coordination','Heli-Ski Coordination','https://images.unsplash.com/photo-1483728642384-2c918d4388b9?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-ski-incentive','Corporate Ski Incentive','https://images.unsplash.com/photo-1418985991508-e47386d96a71?auto=format&fit=crop&w=1600&q=80'],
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
