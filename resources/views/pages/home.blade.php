@extends('layouts.app')

@section('title', 'Northloom Apparel')
@section('meta_description', 'Denver-born DTC essentials and limited drops with SKU counts, preorder windows, and return tickets that live in one ops stack — not a spreadsheet per drop.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Northloom<br>Apparel</h1>
        <p>Denver-born DTC essentials and limited drops with SKU counts, preorder windows, and return tickets that live in one ops stack — not a spreadsheet per drop.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a brand consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View apparel services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Northloom runs essentials drops, limited capsules, wholesale capsules, studio fittings, custom embroidery, and returns / exchanges across the US with Denver pickup.</p>
        <div class="grid-3">
            @foreach([
                ['limited-drops','Limited Drops','Capped size runs with public release windows.','https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1600&q=80'],
                ['essentials-restocks','Essentials Restocks','Core SKUs on a predictable cadence.','https://images.unsplash.com/photo-1489987707025-941f724b4d3e?auto=format&fit=crop&w=1600&q=80'],
                ['studio-fittings','Studio Fittings','Denver sizing appointments with sample notes.','https://images.unsplash.com/photo-1558171813-4c088753af8f?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why shoppers stay with Northloom</h2>
        <p class="lede">A brand that publishes drop calendars, size runs, and return windows before the cart opens — so inventory honesty is part of the product.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Drop calendars</h3>
                <p>Preorder and release windows are public before marketing spend.</p>
            </div>
            <div class="panel">
                <h3>SKU honesty</h3>
                <p>Size runs and restocks sit on the same inventory view.</p>
            </div>
            <div class="panel">
                <h3>ERP-run brand</h3>
                <p>Orders, wholesale, fittings, and invoices share Filament.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Northloom ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>312</strong> Open orders</div>
                    <div class="metric"><strong>$214k</strong> Pipeline</div>
                    <div class="metric"><strong>48</strong> SKU live</div>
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
