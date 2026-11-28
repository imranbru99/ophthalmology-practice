@extends('layouts.app')

@section('title', 'Lumenfield Eye Care')
@section('meta_description', 'Medical and surgical eye care for Austin — comprehensive exams, cataract pathways, and glaucoma follow-ups with ERP-tracked optical orders.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lumenfield<br>Eye Care</h1>
        <p>Medical and surgical eye care for Austin — comprehensive exams, cataract pathways, and glaucoma follow-ups with ERP-tracked optical orders.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an eye exam</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View ophthalmology services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lumenfield provides comprehensive eye exams, cataract consults, glaucoma care, dry-eye clinics, retinal screening pathways, and optical dispensing across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['comprehensive-eye-exam','Comprehensive Exam','Medical eye exams with clear next steps.','https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1600&q=80'],
                ['cataract-pathway','Cataract Pathway','Consult to post-op visits on one plan.','https://images.unsplash.com/photo-1559757175-5700dde67548?auto=format&fit=crop&w=1600&q=80'],
                ['glaucoma-care','Glaucoma Care','IOP and imaging cadence that sticks.','https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin trusts Lumenfield</h2>
        <p class="lede">Eye care that explains imaging, timelines, and optical next steps without rushing the consult room.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Clear procedure pathways</h3>
                <p>Cataract and laser plans include dates, lenses options discussion, and post-op visits.</p>
            </div>
            <div class="panel">
                <h3>Glaucoma follow-up discipline</h3>
                <p>IOP and imaging cadence live on the chart so nothing drifts.</p>
            </div>
            <div class="panel">
                <h3>ERP-run optical</h3>
                <p>Frames, lenses, and invoices sync so pickup calls are accurate.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lumenfield ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>73</strong> Active patients</div>
                    <div class="metric"><strong>$268k</strong> Pipeline</div>
                    <div class="metric"><strong>41</strong> Optical orders</div>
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
