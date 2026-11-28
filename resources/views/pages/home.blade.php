@extends('layouts.app')

@section('title', 'Keepshelf Gift Co')
@section('meta_description', 'Local makers, custom wrap desks, and corporate gift trays for Asheville occasions — a gift shop that tracks SKUs, wrap tickets, and invoices without the scramble.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Keepshelf<br>Gift Co</h1>
        <p>Local makers, custom wrap desks, and corporate gift trays for Asheville occasions — a gift shop that tracks SKUs, wrap tickets, and invoices without the scramble.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a gift order</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse gift services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Keepshelf curates gifts, offers custom wrapping and corporate trays, builds occasion baskets, and supports local maker pop-ups across Asheville.</p>
        <div class="grid-3">
            @foreach([
                ['custom-wrapping','Custom Wrapping','Occasion-ready paper and notes.','https://images.unsplash.com/photo-1513885535751-8b9238bd345a?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-trays','Corporate Trays','Thank-you gifts at scale.','https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1600&q=80'],
                ['occasion-basket','Occasion Basket','Curated stories in a basket.','https://images.unsplash.com/photo-1607345366928-199ea26cfe3e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Asheville shops Keepshelf</h2>
        <p class="lede">Gift people who treat occasion notes and wrap specs as part of the product — not a last-minute paper grab.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Maker-forward shelves</h3>
                <p>Local ceramics, paper goods, and small-batch treats with clear stories.</p>
            </div>
            <div class="panel">
                <h3>Wrap that travels</h3>
                <p>Custom wrap and ship-ready packing for mountain weekends.</p>
            </div>
            <div class="panel">
                <h3>ERP-run counter</h3>
                <p>Orders, inventory, and corporate trays stay in one stack.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Keepshelf ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>312</strong> SKUs</div>
                    <div class="metric"><strong>$22k</strong> Pipeline</div>
                    <div class="metric"><strong>18</strong> Wrap jobs</div>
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
