@extends('layouts.app')
@section('title', 'Beranda — Seoul Serenity')

@section('content')
<div style="max-width:1200px;margin:0 auto;padding:40px 20px;">
  <div style="text-align:center;margin-bottom:60px;">
    <h1 style="font-family:var(--font-display);font-size:64px;margin-bottom:20px;">🇰🇷 Seoul <span style="color:var(--gochujang);">Serenity</span></h1>
    <p style="font-size:18px;color:var(--ash);">Rasakan keautentikan cita rasa Korea dalam setiap suapan</p>
  </div>

  <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(300px,1fr));gap:30px;margin-bottom:60px;">
    <div style="text-align:center;padding:30px;background:var(--parchment);border-radius:16px;">
      <div style="font-size:48px;margin-bottom:16px;">🍲</div>
      <h3>Menu Autentik</h3>
      <p>Resep tradisional Korea dengan bumbu pilihan</p>
    </div>
    <div style="text-align:center;padding:30px;background:var(--parchment);border-radius:16px;">
      <div style="font-size:48px;margin-bottom:16px;">🚚</div>
      <h3>Pengiriman Cepat</h3>
      <p>Sampai di depan pintu Anda dalam 30 menit</p>
    </div>
    <div style="text-align:center;padding:30px;background:var(--parchment);border-radius:16px;">
      <div style="font-size:48px;margin-bottom:16px;">⭐</div>
      <h3>Chef Berpengalaman</h3>
      <p>Dimasak oleh chef profesional dari Korea</p>
    </div>
  </div>

  <div style="text-align:center;">
    <a href="{{ route('customer.menu') }}" class="btn-red" style="padding:16px 40px;font-size:16px;">Lihat Menu →</a>
  </div>
</div>
@endsection