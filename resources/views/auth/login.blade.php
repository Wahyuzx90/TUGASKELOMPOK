@extends('layouts.app')
@section('title', 'Masuk — Seoul Serenity')

@push('styles')
<style>
body { background: var(--cream); display: flex; align-items: center; justify-content: center; min-height: 100vh; }
.login-page { display: flex; border-radius: 20px; overflow: hidden; box-shadow: var(--shadow-lg); width: 900px; }
</style>
@endpush

@section('content')
<div class="login-page">
  <!-- Left Panel -->
  <div class="login-left">
    <div class="deco-circle c1"></div>
    <div class="deco-circle c2"></div>
    <div class="deco-circle c3"></div>
    <div class="hangul-bg">서울</div>
    <div class="login-badge">🇰🇷 Korean Cuisine · Authentic Flavors</div>
    <div class="login-heading">Seoul<br><em>Serenity</em></div>
    <div class="login-line"></div>
    <div class="login-tagline">
      Nikmati cita rasa Korea yang sesungguhnya. Pesan, tunggu, dan rasakan pengalaman kuliner Seoul di meja Anda.
    </div>
  </div>

  <!-- Right Panel -->
  <div class="login-right">
    <div class="login-form-box">
      <div class="lf-eyebrow">Selamat Datang</div>
      <div class="lf-title">Masuk ke Akun Anda</div>

      @if($errors->any())
        <div class="alert alert-error">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="field-group">
          <label class="field-label">Email / No. HP</label>
          <input class="field-input {{ old('email') ? 'focused' : '' }}"
                 type="email" name="email"
                 value="{{ old('email') }}"
                 placeholder="email@contoh.com" required>
        </div>
        <div class="field-group">
          <label class="field-label">Kata Sandi</label>
          <input class="field-input" type="password" name="password" required>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
          <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--ash);cursor:pointer;">
            <input type="checkbox" name="remember" style="accent-color:var(--gochujang);">
            Ingat saya
          </label>
          <a href="#" style="font-size:13px;color:var(--gochujang);font-weight:600;">Lupa kata sandi?</a>
        </div>
        <button type="submit" class="btn btn-red" style="width:100%;justify-content:center;padding:14px;font-size:15px;">
          Masuk →
        </button>
      </form>

      <div class="lf-footer">
        Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
      </div>
      <div class="lf-footer" style="margin-top:10px;">
        <a href="{{ route('staff.login') }}" style="color:var(--sage);font-weight:600;">
          👔 Masuk sebagai Karyawan / Staff
        </a>
      </div>
    </div>
  </div>
</div>
@endsection
