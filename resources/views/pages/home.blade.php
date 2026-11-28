@extends('layouts.app')

@section('title', 'Clayridge Studio')
@section('meta_description', 'Seattle art studio for ceramics, drawing, and painting classes — kiln queues, memberships, and invoices tracked so makers spend time at the wheel, not in a waitlist spreadsheet.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Clayridge<br>Studio</h1>
        <p>Seattle art studio for ceramics, drawing, and painting classes — kiln queues, memberships, and invoices tracked so makers spend time at the wheel, not in a waitlist spreadsheet.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Join a class session</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse studio offerings</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clayridge Studio offers ceramics wheel classes, drawing foundations, painting intensives, open-studio memberships, private workshops, and commission consults across Seattle and the Eastside.</p>
        <div class="grid-3">
            @foreach([
                ['ceramics-class','Ceramics Class','Wheel series with kiln included.','https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=1600&q=80'],
                ['open-studio-membership','Open Studio Membership','Hours, clay, and kiln credits.','https://images.unsplash.com/photo-1460661419401-ecce6199ca7e?auto=format&fit=crop&w=1600&q=80'],
                ['drawing-foundations','Drawing Foundations','Labs for line and composition.','https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Seattle makers choose Clayridge</h2>
        <p class="lede">A studio that treats class seats, kiln firings, and clay inventory as one system — not three chalkboards that disagree.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Classes with real seats</h3>
                <p>Levels, materials, and instructor notes sit on the same engagement.</p>
            </div>
            <div class="panel">
                <h3>Kiln queues that stick</h3>
                <p>Bisque and glaze firings schedule against actual shelf capacity.</p>
            </div>
            <div class="panel">
                <h3>ERP-run memberships</h3>
                <p>Open studio hours, kits, and invoices share one timeline from trial to show.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Clayridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>86</strong> Active members</div>
                    <div class="metric"><strong>$52k</strong> Class pipeline</div>
                    <div class="metric"><strong>7</strong> Kiln loads</div>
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
