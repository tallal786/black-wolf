@extends('layouts.site')
@section('title', $s('site_name').' | ERP Software & Uber-like Apps')

@section('content')
<header class="hero" id="home">
  <div class="grid-bg"></div>
  <div class="wrap">
    <div>
      <span class="pill"><i></i> {{ $s('hero_pill') }}</span>
      <h1>{{ \App\Support\Fmt::highlight($s('hero_title')) }}</h1>
      <p>{{ $s('hero_text') }}</p>
      <div class="cta">
        <a href="#products" class="btn primary">See our products &rarr;</a>
        <a href="#contact" class="btn">Start a project</a>
      </div>
      <div class="stats">
        @foreach ([1, 2, 3] as $n)
          <div><b>{{ $s("stat{$n}_value") }}</b><span>{{ $s("stat{$n}_label") }}</span></div>
        @endforeach
      </div>
    </div>
    <div class="hero-art"><div class="logo-orb"><img src="{{ asset('img/01-biglogo.png') }}" alt="BlackWolf logo"></div></div>
  </div>
</header>

@if ($products->count())
<section class="products" id="products">
  <div class="wrap">
    <div class="head rv"><span class="eyebrow">Our products</span><h2>{{ $s('products_title') }}</h2><p class="lead">{{ $s('products_text') }}</p></div>
    <div class="prod-grid">
      @foreach ($products as $p)
      <article class="prod rv" style="--c1:{{ $p->color1 }};--c2:{{ $p->color2 }}">
        <div class="prod-top"><span class="badge">Product {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span class="soon {{ $p->status === 'live' ? 'live' : '' }}">{{ $p->status === 'live' ? 'Live' : 'Coming soon' }}</span></div>
        <div class="prod-logo">{{ $p->logo_letter }}</div>
        <h3>{{ $p->name }}</h3>
        @if ($p->tagline)<p class="tagline">{{ $p->tagline }}</p>@endif
        @if ($p->description)<p>{{ $p->description }}</p>@endif
        @if ($p->features)<ul>@foreach ($p->features as $f)<li>{{ $f }}</li>@endforeach</ul>@endif
        @if ($p->url && $p->status === 'live')
          <a class="btn primary" href="{{ $p->url }}" target="_blank" rel="noopener">Visit {{ $p->name }} &nearr;</a>
        @else
          <a class="btn primary" href="#contact">Get early access &rarr;</a>
        @endif
      </article>
      @endforeach
    </div>
  </div>
</section>
@endif

<section class="about" id="about">
  <div class="wrap">
    <div class="about-img rv"><img src="{{ asset('img/05-introimg.jpg') }}" alt="Our team at work" loading="lazy"></div>
    <div class="rv">
      <span class="eyebrow">About us</span>
      <h2>{{ $s('about_title') }}</h2>
      <p class="lead">{{ $s('about_text') }}</p>
      <div class="values">
        <div class="val"><div class="ic">&#9889;</div><div><h3>Crafting digital experiences</h3><p>We turn lines of code into products people enjoy using.</p></div></div>
        <div class="val"><div class="ic">&#127919;</div><div><h3>Customer value first</h3><p>Transparent work, honest timelines and consistent quality.</p></div></div>
        <div class="val"><div class="ic">&#10024;</div><div><h3>Built around you</h3><p>No one-size-fits-all. Every solution is tailored to your goals.</p></div></div>
      </div>
    </div>
  </div>
</section>

<section class="services" id="services">
  <div class="wrap">
    <div class="head rv"><span class="eyebrow">What we do</span><h2>{{ $s('services_title') }}</h2><p class="lead">{{ $s('services_text') }}</p></div>
    <div class="cards">
      @foreach ($services as $sv)
      <article class="card rv">
        <div class="ic">{{ $sv->icon }}</div>
        <h3>{{ $sv->title }}</h3>
        <p>{{ $sv->description }}</p>
        @if ($sv->tags)<div class="tags">@foreach ($sv->tags as $t)<span>{{ $t }}</span>@endforeach</div>@endif
      </article>
      @endforeach
    </div>
  </div>
</section>

<section class="process" id="process">
  <div class="wrap">
    <div class="head rv"><span class="eyebrow">How we work</span><h2>{{ $s('process_title') }}</h2><p class="lead">{{ $s('process_text') }}</p></div>
    <div class="steps">
      <div class="step rv"><h3>Discover</h3><p>We listen, learn your goals and define what success looks like.</p></div>
      <div class="step rv"><h3>Build fast</h3><p>AI-assisted development turns ideas into working software in days, not months.</p></div>
      <div class="step rv"><h3>Test version</h3><p>You get a live test version to try, review and give feedback on early.</p></div>
      <div class="step rv"><h3>Launch &amp; grow</h3><p>We refine, deploy and keep supporting you as you scale.</p></div>
    </div>
  </div>
</section>

@if ($posts->count())
<section id="latest">
  <div class="wrap">
    <div class="head rv"><span class="eyebrow">From the blog</span><h2>Latest articles.</h2></div>
    <div class="posts">
      @foreach ($posts as $post) @include('blog._card', ['post' => $post]) @endforeach
    </div>
    <p style="margin-top:34px"><a class="btn" href="{{ route('blog.index') }}">All articles &rarr;</a></p>
  </div>
</section>
@endif

<section class="contact" id="contact">
  <div class="wrap">
    <div class="box rv">
      <div>
        <span class="eyebrow">Contact</span>
        <h2>{{ $s('contact_title') }}</h2>
        <p class="lead">{{ $s('contact_text') }}</p>
        <div class="info">
          @if ($s('phone'))<a href="tel:{{ preg_replace('/[^+\d]/', '', $s('phone')) }}"><em>&#128222;</em>{{ $s('phone') }}</a>@endif
          @if ($s('address'))<div><em>&#128205;</em>{{ $s('address') }}</div>@endif
        </div>
      </div>
      <form id="cform" action="{{ route('contact.store') }}" method="post" novalidate>
        @csrf
        <div class="row2">
          <input type="text" name="name" placeholder="Your name" required autocomplete="name">
          <input type="email" name="email" placeholder="Email address" required autocomplete="email">
        </div>
        <input type="text" name="subject" placeholder="Subject" required>
        <textarea name="message" placeholder="Tell us about your project" required></textarea>
        <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
        <button class="btn primary" type="submit">Send message &rarr;</button>
        <div class="status" id="status" role="status"></div>
      </form>
    </div>
  </div>
</section>
@endsection
