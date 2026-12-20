<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">
<title>Admin login | BlackWolf</title>
<style>
*{box-sizing:border-box;margin:0}body{font-family:Inter,system-ui,sans-serif;background:#07080c;color:#e8eaf3;min-height:100vh;display:grid;place-items:center;padding:20px}
.box{width:100%;max-width:400px;background:#11141d;border:1px solid #232842;border-radius:18px;padding:34px}
img{width:56px;filter:invert(1);display:block;margin:0 auto 14px}h1{text-align:center;font-size:1.4rem;margin-bottom:22px}
label{display:block;margin:14px 0 6px;font-size:.9rem}input[type=email],input[type=password]{width:100%;padding:12px 14px;border-radius:10px;border:1px solid #232842;background:#0d1020;color:#fff;font:inherit}
input:focus{outline:none;border-color:#7c5cff}.chk{display:flex;gap:8px;align-items:center;margin-top:14px;font-size:.88rem}
button{width:100%;margin-top:20px;padding:13px;border:0;border-radius:999px;background:linear-gradient(120deg,#7c5cff,#22d3ee);font:inherit;font-weight:700;cursor:pointer}
.err{background:rgba(248,113,113,.1);border:1px solid rgba(248,113,113,.4);color:#f87171;padding:10px 14px;border-radius:10px;margin-bottom:8px;font-size:.9rem}
</style></head><body>
<form class="box" method="post" action="{{ route('admin.login') }}">
  @csrf
  <img src="{{ asset('img/01-biglogo.png') }}" alt="">
  <h1>BlackWolf Admin</h1>
  @error('email')<div class="err">{{ $message }}</div>@enderror
  <label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus>
  <label>Password</label><input type="password" name="password" required>
  <label class="chk"><input type="checkbox" name="remember"> Keep me signed in</label>
  <button>Sign in</button>
</form></body></html>
