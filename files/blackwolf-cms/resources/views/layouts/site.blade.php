<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', $s('site_name'))</title>
<meta name="description" content="@yield('description', $s('meta_description'))">
<meta name="theme-color" content="#07080c">
<meta property="og:title" content="@yield('title', $s('site_name'))">
<meta property="og:description" content="@yield('description', $s('meta_description'))">
@yield('og')
<link rel="icon" href="{{ asset('img/01-biglogo.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
</head>
<body>
<div id="preloader"><img src="{{ asset('img/01-biglogo.png') }}" alt=""></div>

<nav class="top">
  <div class="wrap">
    <a href="{{ route('home') }}" class="brand"><img src="{{ asset('img/01-biglogo.png') }}" alt="">BlackWolf</a>
    <div class="links">
      <a href="{{ route('home') }}#products">Products</a>
      <a href="{{ route('home') }}#about">About</a>
      <a href="{{ route('home') }}#services">Services</a>
      <a href="{{ route('home') }}#process">Process</a>
      <a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'active' : '' }}">Blog</a>
      <a href="{{ route('home') }}#contact" class="btn primary">Let's talk</a>
    </div>
    <button class="burger" aria-label="Menu">&#9776;</button>
  </div>
</nav>

@yield('content')

<footer>
  <div class="wrap">
    <span>&copy; {{ date('Y') }} {{ $s('footer_text') }}</span>
    <span><a href="{{ route('blog.index') }}">Blog</a> &nbsp;·&nbsp; <a href="#">Back to top &uarr;</a></span>
  </div>
</footer>
<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}"></script>
</body>
</html>
