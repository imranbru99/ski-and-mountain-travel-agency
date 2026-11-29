@extends('layouts.app')

@section('title', 'Powderlane Mountain Travel')
@section('meta_description', 'Denver ski and mountain travel — lodge holds, lift-pass timing, and gear notes so your alpine trip is planned before the storm week scramble.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Powderlane<br>Mountain Travel</h1>
        <p>Denver ski and mountain travel — lodge holds, lift-pass timing, and gear notes so your alpine trip is planned before the storm week scramble.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a mountain trip</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse ski packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Powderlane books multi-resort ski weeks, lodge getaways, backcountry intro packages, family mountain holidays, heli-ski coordination, and corporate ski incentives across the Rockies.</p>
        <div class="grid-3">
            @foreach([
                ['multi-resort-ski-week','Ski Weeks','Multi-resort days with lodge timing.','https://images.unsplash.com/photo-1551524559-8af4e6624178?auto=format&fit=crop&w=1600&q=80'],
                ['family-mountain-holiday','Family Mountain','Lessons, rentals, and downtime blocks.','https://images.unsplash.com/photo-1605540436563-5bca919a8293?auto=format&fit=crop&w=1600&q=80'],
                ['heli-ski-coordination','Heli Coordination','Weather holds and lodge staging.','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Denver books Powderlane</h2>
        <p class="lede">A mountain travel agency that treats lodging, passes, and gear rentals as one trip file — not three apps fighting your calendar.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Lodge + pass timing</h3>
                <p>Check-in and lift windows documented together.</p>
            </div>
            <div class="panel">
                <h3>Gear rental visibility</h3>
                <p>Skis, boards, and helmets decrement against the trip.</p>
            </div>
            <div class="panel">
                <h3>ERP-run alpine bookings</h3>
                <p>Deposits, invoices, and storm holds share one board.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Powderlane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>26</strong> Active trips</div>
                    <div class="metric"><strong>$195k</strong> Pipeline</div>
                    <div class="metric"><strong>9</strong> Storm-week holds</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
