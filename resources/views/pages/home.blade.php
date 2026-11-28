@extends('layouts.app')

@section('title', 'Pinlane Lanes')
@section('meta_description', 'Milwaukee bowling with open-bowl blocks, league nights, and party packages — every lane hour, shoe pair, and invoice tracked in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pinlane<br>Lanes</h1>
        <p>Milwaukee bowling with open-bowl blocks, league nights, and party packages — every lane hour, shoe pair, and invoice tracked in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve lanes</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See bowling services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pinlane offers open bowl, league nights, birthday parties, cosmic bowl, shoe rentals, and pro-shop ball drilling across Milwaukee and south metro.</p>
        <div class="grid-3">
            @foreach([
                ['open-bowl-block','Open Bowl Block','Hourly lanes for groups.','https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80'],
                ['league-night','League Night','Season sheets with dues.','https://images.unsplash.com/photo-1578662996442-48f60103fc96?auto=format&fit=crop&w=1600&q=80'],
                ['birthday-party-package','Birthday Party Package','Timed host lanes and shoes.','https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Milwaukee bowls at Pinlane</h2>
        <p class="lede">An alley that treats lane hours, shoe inventory, and league standings as one board — not sticky notes at the counter.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Lane blocks that stick</h3>
                <p>Party and league holds do not collide.</p>
            </div>
            <div class="panel">
                <h3>Shoes sized and counted</h3>
                <p>Rental stock lives next to the booking.</p>
            </div>
            <div class="panel">
                <h3>ERP for league nights</h3>
                <p>Scoresheets, dues, and lane assigns share one view.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Pinlane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>24</strong> Lanes live</div>
                    <div class="metric"><strong>$29k</strong> Week revenue</div>
                    <div class="metric"><strong>6</strong> Parties Sat</div>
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
