<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="robots" content="noindex,nofollow">
<title>@yield('title', 'Admin') | BlackWolf CMS</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
<style>
:root{--bg:#0b0d14;--side:#0f121b;--card:#141826;--line:#232842;--text:#e8eaf3;--muted:#8d94ad;--a:#7c5cff;--a2:#22d3ee;--ok:#34d399;--err:#f87171}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Inter,system-ui,sans-serif;background:var(--bg);color:var(--text);font-size:15px;line-height:1.55}
a{color:inherit;text-decoration:none}
.shell{display:grid;grid-template-columns:240px 1fr;min-height:100vh}
aside{background:var(--side);border-right:1px solid var(--line);padding:22px 14px;position:sticky;top:0;height:100vh;display:flex;flex-direction:column;gap:4px}
aside .logo{display:flex;align-items:center;gap:10px;font-weight:700;padding:6px 10px 20px}
aside .logo img{width:30px;filter:invert(1)}
aside a.nav{padding:10px 12px;border-radius:10px;color:var(--muted);display:flex;justify-content:space-between;align-items:center}
aside a.nav:hover{background:#171b2c;color:#fff}
aside a.nav.on{background:linear-gradient(120deg,rgba(124,92,255,.25),rgba(34,211,238,.12));color:#fff}
.badge{background:var(--a);color:#fff;border-radius:999px;font-size:.72rem;padding:1px 8px}
aside .bottom{margin-top:auto;display:grid;gap:6px}
main{padding:34px 40px;max-width:1100px;width:100%}
h1{font-size:1.6rem;margin-bottom:6px}
.sub{color:var(--muted);margin-bottom:26px}
.top{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:22px;flex-wrap:wrap}
.card{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:22px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:14px;margin-bottom:24px}
.stat b{display:block;font-size:1.9rem}
.stat span{color:var(--muted);font-size:.85rem}
table{width:100%;border-collapse:collapse}
th,td{text-align:left;padding:12px 10px;border-bottom:1px solid var(--line);vertical-align:middle}
th{color:var(--muted);font-weight:500;font-size:.82rem;text-transform:uppercase;letter-spacing:.06em}
tr.unread td{font-weight:600}
.btn{display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:10px;border:1px solid var(--line);background:#1a1f33;color:var(--text);cursor:pointer;font:inherit;font-weight:500}
.btn:hover{border-color:#3a4170}
.btn.p{background:linear-gradient(120deg,var(--a),var(--a2));border:0;color:#06070b;font-weight:600}
.btn.d{color:var(--err)}
.btn.s{padding:5px 11px;font-size:.85rem}
label{display:block;font-weight:500;margin:16px 0 6px;font-size:.9rem}
.hint{color:var(--muted);font-size:.8rem;margin-top:4px}
input[type=text],input[type=email],input[type=password],input[type=url],input[type=number],input[type=datetime-local],select,textarea{width:100%;padding:11px 13px;border-radius:10px;border:1px solid var(--line);background:#0d1020;color:var(--text);font:inherit}
input:focus,select:focus,textarea:focus{outline:none;border-color:var(--a)}
input[type=color]{width:60px;height:40px;border:1px solid var(--line);border-radius:8px;background:none}
textarea{min-height:110px;resize:vertical}
.row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.chk{display:flex;align-items:center;gap:8px;margin-top:18px}
.chk input{width:auto}
.flash{padding:12px 16px;border-radius:10px;margin-bottom:20px;background:rgba(52,211,153,.12);border:1px solid rgba(52,211,153,.4);color:var(--ok)}
.errors{padding:12px 16px;border-radius:10px;margin-bottom:20px;background:rgba(248,113,113,.1);border:1px solid rgba(248,113,113,.4);color:var(--err)}
.tag{font-size:.75rem;padding:3px 10px;border-radius:999px;border:1px solid var(--line);color:var(--muted)}
.tag.on{color:var(--ok);border-color:rgba(52,211,153,.5)}
.tag.warn{color:#fbbf24;border-color:rgba(251,191,36,.5)}
.thumb{width:84px;height:48px;border-radius:8px;object-fit:cover;background:#0d1020}
.tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:6px}
fieldset{border:1px solid var(--line);border-radius:12px;padding:6px 20px 20px;margin-bottom:20px}
legend{padding:0 8px;color:var(--a2);font-weight:600}
.pre{white-space:pre-wrap;line-height:1.7}
.actions{display:flex;gap:8px;justify-content:flex-end}
@media(max-width:800px){.shell{grid-template-columns:1fr}aside{position:static;height:auto;flex-direction:row;flex-wrap:wrap}aside .bottom{margin:0;display:flex}main{padding:22px 16px}.row{grid-template-columns:1fr}}
</style>
@stack('head')
</head>
<body>
<div class="shell">
  <aside>
    <div class="logo"><img src="{{ asset('img/01-biglogo.png') }}" alt="">BlackWolf CMS</div>
    @php $unread = \App\Models\Message::whereNull('read_at')->count(); @endphp
    <a class="nav {{ request()->routeIs('admin.dashboard') ? 'on' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a class="nav {{ request()->routeIs('admin.messages.*') ? 'on' : '' }}" href="{{ route('admin.messages.index') }}">Messages @if($unread)<span class="badge">{{ $unread }}</span>@endif</a>
    <a class="nav {{ request()->routeIs('admin.posts.*') ? 'on' : '' }}" href="{{ route('admin.posts.index') }}">Blog posts</a>
    <a class="nav {{ request()->routeIs('admin.products.*') ? 'on' : '' }}" href="{{ route('admin.products.index') }}">Products</a>
    <a class="nav {{ request()->routeIs('admin.services.*') ? 'on' : '' }}" href="{{ route('admin.services.index') }}">Services</a>
    <a class="nav {{ request()->routeIs('admin.settings.*') ? 'on' : '' }}" href="{{ route('admin.settings.edit') }}">Site content</a>
    <div class="bottom">
      <a class="nav" href="{{ route('home') }}" target="_blank">View website &nearr;</a>
      <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="btn" style="width:100%">Log out</button></form>
    </div>
  </aside>
  <main>
    @if (session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
    @if ($errors->any())<div class="errors">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    @yield('content')
  </main>
</div>
@stack('scripts')
</body>
</html>
