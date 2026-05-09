@extends('layouts.dashboard')
@section('title', isset($menu) ? 'Edit Menu' : 'Tambah Menu')
@section('role', 'Owner')
@section('sidebar-role', '👑 Owner')

@section('sidebar-nav')
<div class="nav-section-label">Laporan</div>
<a href="{{ route('owner.reports') }}" class="nav-item"><span class="ni">📊</span> Laporan Penjualan</a>
<a href="{{ route('owner.orders') }}" class="nav-item"><span class="ni">📋</span> Semua Pesanan</a>
<a href="{{ route('owner.menus') }}" class="nav-item active"><span class="ni">🍽️</span> Manajemen Menu</a>
@endsection

@section('page-title', isset($menu) ? 'Edit Menu' : 'Tambah Menu Baru')
@section('page-sub', 'Manajemen Menu · Seoul Serenity')

@section('content')
<div class="two-col" style="max-width:900px;">
  <div class="card">
    <form method="POST" action="{{ isset($menu) ? route('owner.menus.update', $menu) : route('owner.menus.store') }}">
      @csrf
      @if(isset($menu)) @method('PUT') @endif

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div class="field-group" style="grid-column:span 2;">
          <label class="field-label">Nama Menu (Indonesia)</label>
          <input class="field-input" type="text" name="name" value="{{ old('name', $menu->name ?? '') }}" required>
        </div>
        <div class="field-group">
          <label class="field-label">Nama Korea (Opsional)</label>
          <input class="field-input" type="text" name="name_ko" value="{{ old('name_ko', $menu->name_ko ?? '') }}">
        </div>
        <div class="field-group">
          <label class="field-label">Kategori</label>
          <select class="field-select" name="category" required>
            @foreach(['Sup & Jjigae','BBQ & Grill','Nasi & Bento','Mie','Minuman','Lain-lain'] as $cat)
            <option value="{{ $cat }}" {{ old('category', $menu->category ?? '') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
          </select>
        </div>
        <div class="field-group" style="grid-column:span 2;">
          <label class="field-label">Deskripsi</label>
          <textarea class="field-input" name="description" rows="2">{{ old('description', $menu->description ?? '') }}</textarea>
        </div>
        <div class="field-group">
          <label class="field-label">Harga (Rp)</label>
          <input class="field-input" type="number" name="price" value="{{ old('price', $menu->price ?? '') }}" min="0" required>
        </div>
        <div class="field-group">
          <label class="field-label">Emoji</label>
          <input class="field-input" type="text" name="emoji" value="{{ old('emoji', $menu->emoji ?? '🍽️') }}">
        </div>
        <div class="field-group">
          <label class="field-label">Background Card</label>
          <select class="field-select" name="bg_class">
            @foreach(['bg-k1','bg-k2','bg-k3','bg-k4','bg-k5','bg-k6','bg-k7','bg-k8'] as $bg)
            <option value="{{ $bg }}" {{ old('bg_class', $menu->bg_class ?? 'bg-k1') == $bg ? 'selected' : '' }}>{{ $bg }}</option>
            @endforeach
          </select>
        </div>
        <div class="field-group">
          <label class="field-label" style="margin-bottom:12px;">Opsi</label>
          <div style="display:flex;gap:16px;">
            <label style="display:flex;align-items:center;gap:8px;font-size:14px;cursor:pointer;">
              <input type="checkbox" name="is_available" value="1" {{ old('is_available', $menu->is_available ?? true) ? 'checked' : '' }} style="accent-color:var(--gochujang);">
              Tersedia
            </label>
            <label style="display:flex;align-items:center;gap:8px;font-size:14px;cursor:pointer;">
              <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $menu->is_featured ?? false) ? 'checked' : '' }} style="accent-color:var(--gold);">
              Unggulan
            </label>
          </div>
        </div>
      </div>

      <div style="display:flex;gap:10px;margin-top:8px;">
        <button type="submit" class="btn btn-red">
          {{ isset($menu) ? '💾 Simpan Perubahan' : '+ Tambah Menu' }}
        </button>
        <a href="{{ route('owner.menus') }}" class="btn btn-ghost">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection