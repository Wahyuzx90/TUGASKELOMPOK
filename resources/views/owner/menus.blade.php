@extends('layouts.dashboard')
@section('title', 'Manajemen Menu')
@section('role', 'Owner')
@section('sidebar-role', '👑 Owner')

@section('sidebar-nav')
<div class="nav-section-label">Laporan</div>
<a href="{{ route('owner.reports') }}" class="nav-item">
  <span class="ni">📊</span> Laporan Penjualan
</a>
<a href="{{ route('owner.orders') }}" class="nav-item">
  <span class="ni">📋</span> Semua Pesanan
</a>
<a href="{{ route('owner.menus') }}" class="nav-item active">
  <span class="ni">🍽️</span> Manajemen Menu
</a>
@endsection

@section('page-title', 'Manajemen Menu')
@section('page-sub', 'Kelola daftar menu Seoul Serenity')

@section('topbar-actions')
<a href="{{ route('owner.menus.create') }}" class="btn btn-red" style="padding:9px 18px;font-size:13px;">+ Tambah Menu</a>
@endsection

@section('content')
<div class="menu-grid">
  @forelse($menus ?? [] as $menu)
  <div class="menu-card">
    <div class="menu-card-img {{ $menu->bg_class ?? 'bg-k1' }}">{{ $menu->emoji ?? '🍽️' }}</div>
    <div class="menu-card-body">
      <div class="mc-cat">{{ $menu->category }}</div>
      <div class="mc-name">{{ $menu->name }}</div>
      <div class="mc-ko">{{ $menu->name_ko }}</div>
      <div class="mc-footer">
        <div class="mc-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
        <a href="{{ route('owner.menus.edit', $menu) }}" style="font-size:12px;color:var(--gochujang);font-weight:600;text-decoration:none;">Edit</a>
      </div>
      <div style="margin-top:10px;display:flex;gap:6px;">
        <a href="{{ route('owner.menus.edit', $menu) }}" class="btn btn-ghost" style="padding:5px 12px;font-size:12px;flex:1;justify-content:center;">✏️ Edit</a>
        <form method="POST" action="{{ route('owner.menus.destroy', $menu) }}">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-outline" style="padding:5px 12px;font-size:12px;" onclick="return confirm('Hapus menu ini?')">🗑</button>
        </form>
      </div>
    </div>
  </div>
  @empty
  <div style="text-align:center; padding:60px; background:white; border-radius:20px;">
    <div style="font-size:64px;">🍽️</div>
    <h3>Belum ada menu</h3>
    <p style="margin-top:10px;">Silakan tambah menu baru.</p>
    <a href="{{ route('owner.menus.create') }}" class="btn-red" style="display:inline-block; margin-top:20px;">+ Tambah Menu</a>
  </div>
  @endforelse
</div>
@endsection