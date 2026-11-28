@extends('layouts.app')

@section('title', 'Planridge EF Coaching')
@section('meta_description', 'Executive function coaching that builds planning boards, initiation cues, and follow-through loops — for students and professionals across Puget Sound.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Planridge<br>EF Coaching</h1>
        <p>Executive function coaching that builds planning boards, initiation cues, and follow-through loops — for students and professionals across Puget Sound.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an EF coaching consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse EF programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Planridge offers EF assessments, planning board design, initiation coaching, working memory supports, student semester systems, and professional follow-through labs across Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['ef-assessment','EF Assessment','Name the real bottlenecks first.','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['planning-board-design','Planning Board Design','Visible plans you can revise.','https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1600&q=80'],
                ['initiation-coaching','Initiation Coaching','Starts that do not need perfect motivation.','https://images.unsplash.com/photo-1506784983877-45594efa4cbe?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why clients choose Planridge</h2>
        <p class="lede">EF coaching that externalizes the hard parts — planning, starting, and finishing — with tools you can see and revise.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Visible planning</h3>
                <p>Boards and time maps replace mental juggling that fails under load.</p>
            </div>
            <div class="panel">
                <h3>Initiation cues</h3>
                <p>We design starts that do not require perfect motivation.</p>
            </div>
            <div class="panel">
                <h3>ERP-run caseloads</h3>
                <p>Sessions, kits, invoices, and skill labs stay coordinated for coaches and clients.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Planridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>27</strong> Active clients</div>
                    <div class="metric"><strong>$104k</strong> Pipeline</div>
                    <div class="metric"><strong>14</strong> Skill labs</div>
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
