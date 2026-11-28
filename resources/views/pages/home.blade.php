@extends('layouts.app')

@section('title', 'Northline Acupuncture')
@section('meta_description', 'Minneapolis clinic care with written intakes, treatment plans, and herb inventory — appointments that respect needle time and room turnover.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Northline<br>Acupuncture</h1>
        <p>Minneapolis clinic care with written intakes, treatment plans, and herb inventory — appointments that respect needle time and room turnover.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request an intake</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View clinic services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Northline provides initial intakes, follow-up acupuncture, fertility support series, cupping, herbal consults, and community clinic hours across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['initial-intake','Initial Intake Visit','History, goals, and first treatment when appropriate.','https://images.unsplash.com/photo-1512290923902-8a9f81dc236c?auto=format&fit=crop&w=1600&q=80'],
                ['follow-up-treatment','Follow-Up Treatment','Plan-based visits with prior response notes.','https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80'],
                ['fertility-support','Fertility Support Series','Cycle-aware packs with review checkpoints.','https://images.unsplash.com/photo-1666214280557-f1b5022eb634?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Twin Cities choose Northline</h2>
        <p class="lede">Practitioners who document point strategies and response notes so follow-ups are progress — not starting over.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Intake before needles</h3>
                <p>Health history and goals land on the chart before the first treatment.</p>
            </div>
            <div class="panel">
                <h3>Plan-based visits</h3>
                <p>Series packages include visit counts and review checkpoints.</p>
            </div>
            <div class="panel">
                <h3>ERP-run clinic</h3>
                <p>Rooms, herbs, invoices, and appointments share one Filament stack.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Northline ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>64</strong> Active patients</div>
                    <div class="metric"><strong>$88k</strong> Pipeline</div>
                    <div class="metric"><strong>11</strong> Open slots</div>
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
