@extends('layouts.app')

@section('title', 'Cadencerail Spin Studio')
@section('meta_description', 'Coach-led rides, playlist drops, and bike numbers Austin members can lock — class packs and shoe rentals tracked so the room never overbooks.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Cadencerail<br>Spin Studio</h1>
        <p>Coach-led rides, playlist drops, and bike numbers Austin members can lock — class packs and shoe rentals tracked so the room never overbooks.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve a bike</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See class packs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cadencerail runs signature rides, endurance climbs, rhythm sprints, intro spin clinics, class packs, and shoe rentals across Austin and Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['signature-ride','Signature Ride','45-minute coach-led playlist rides.','https://images.unsplash.com/photo-1517963879433-6ad2b056d712?auto=format&fit=crop&w=1600&q=80'],
                ['endurance-climb','Endurance Climb','Hill intervals with resistance cues.','https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1600&q=80'],
                ['class-pack','Class Pack','5–20 rides with clear expiration windows.','https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin rides Cadencerail</h2>
        <p class="lede">Studios that treat bike numbers and shoe sizes like inventory — not hope.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Bike-number holds</h3>
                <p>Every reservation locks a numbered bike before doors open.</p>
            </div>
            <div class="panel">
                <h3>Coach playlists</h3>
                <p>Ride profiles and music notes sit on the class job.</p>
            </div>
            <div class="panel">
                <h3>ERP-run packs</h3>
                <p>Class packs, rentals, and invoices live next to the schedule.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Cadencerail ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>36</strong> Weekly rides</div>
                    <div class="metric"><strong>$86k</strong> Pipeline</div>
                    <div class="metric"><strong>48</strong> Bikes ready</div>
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
