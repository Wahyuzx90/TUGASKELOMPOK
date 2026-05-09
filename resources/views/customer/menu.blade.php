@extends('layouts.app')
@section('title', 'Menu — Seoul Serenity')

@push('styles')
<style>
body { background: var(--ink); }
.customer-layout { display: flex; flex-direction: column; min-height: 100vh; }
.customer-body { display: flex; flex: 1; }
.menu-area { flex: 1; padding: 28px 32px; background: var(--parchment); overflow-y: auto; }

/* ── Cart Panel ── */
.cart-panel {
  width: 380px;
  background: white;
  border-left: 1px solid rgba(0,0,0,0.05);
  display: flex;
  flex-direction: column;
  position: sticky;
  top: 0;
  height: 100vh;
  overflow-y: auto;
}
.cart-head {
  padding: 24px;
  border-bottom: 1px solid rgba(0,0,0,0.05);
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: white;
  position: sticky;
  top: 0;
  z-index: 10;
}
.cart-title { font-size: 20px; font-weight: 700; font-family: var(--font-display); }
.cart-count {
  background: var(--gochujang);
  color: white;
  width: 28px;
  height: 28px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
  font-weight: 600;
}
.cart-items { flex: 1; padding: 20px; overflow-y: auto; }
.ci-row {
  display: flex;
  gap: 12px;
  margin-bottom: 20px;
  padding-bottom: 20px;
  border-bottom: 1px solid rgba(0,0,0,0.05);
  align-items: center;
}
.ci-thumb {
  width: 60px;
  height: 60px;
  background: var(--parchment);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 32px;
  overflow: hidden;
  flex-shrink: 0;
}
.ci-thumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 12px;
}
.ci-info { flex: 1; }
.ci-name { font-weight: 600; margin-bottom: 4px; }
.ci-price { font-size: 14px; color: var(--gochujang); font-weight: 600; }
.ci-qty-control { display: flex; align-items: center; gap: 8px; margin-top: 8px; }
.qty-btn {
  width: 28px;
  height: 28px;
  border-radius: 6px;
  border: 1px solid #ddd;
  background: white;
  cursor: pointer;
  transition: all 0.2s;
}
.qty-btn:hover { background: var(--gochujang); color: white; border-color: var(--gochujang); }
.qty-value { font-weight: 600; min-width: 30px; text-align: center; }
.remove-btn {
  background: none;
  border: none;
  color: #999;
  font-size: 11px;
  cursor: pointer;
  margin-top: 4px;
}
.remove-btn:hover { color: #f44336; }
.cart-footer {
  padding: 20px;
  border-top: 1px solid rgba(0,0,0,0.1);
  background: white;
  position: sticky;
  bottom: 0;
}
.cart-total-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px; }
.divider { height: 1px; background: rgba(0,0,0,0.1); margin: 12px 0; }
.cart-total-final { display: flex; justify-content: space-between; font-size: 18px; font-weight: 700; margin: 15px 0 20px; }
.cart-total-label { font-size: 16px; }
.cart-total-amount { color: var(--gochujang); font-size: 22px; }
.cart-checkout-btn {
  width: 100%;
  background: var(--gochujang);
  color: white;
  border: none;
  padding: 14px;
  border-radius: 12px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s;
  text-align: center;
  text-decoration: none;
  display: block;
}
.cart-checkout-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(194,59,34,0.3); }
.cart-checkout-btn:disabled { background: #ccc; cursor: not-allowed; transform: none; }

/* ── Menu Card ── */
.menu-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 24px;
  margin-top: 20px;
}
.menu-card {
  background: white;
  border-radius: 16px;
  overflow: hidden;
  transition: all 0.3s;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.menu-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,0.1); }

/* ── Menu Card Image — foto nyata ── */
.menu-card-img {
  height: 180px;
  overflow: hidden;
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
}
.menu-card-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.4s ease;
}
.menu-card:hover .menu-card-img img { transform: scale(1.05); }

/* Fallback emoji jika foto tidak ada */
.menu-card-img .emoji-fallback {
  font-size: 64px;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  height: 100%;
}

/* Background fallback per kategori */
.bg-sup     { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
.bg-bbq     { background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); }
.bg-nasi    { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
.bg-mie     { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
.bg-minuman { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); }
.bg-snack   { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }

/* Badge kategori di atas foto */
.menu-card-img .cat-badge {
  position: absolute;
  top: 10px;
  left: 10px;
  background: rgba(0,0,0,0.55);
  color: #fff;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 0.5px;
  padding: 3px 10px;
  border-radius: 20px;
  backdrop-filter: blur(4px);
  text-transform: uppercase;
}

.menu-card-body { padding: 16px; }
.mc-cat { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: var(--ash); margin-bottom: 8px; }
.mc-name { font-size: 18px; font-weight: 700; margin-bottom: 4px; }
.mc-ko { font-size: 12px; color: var(--ash); margin-bottom: 8px; }
.mc-desc { font-size: 13px; color: #666; line-height: 1.5; margin-bottom: 12px; }
.mc-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 12px; }
.mc-price { font-size: 20px; font-weight: 700; color: var(--gochujang); }
.mc-add-btn {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: var(--gochujang);
  border: none;
  color: white;
  font-size: 20px;
  cursor: pointer;
  transition: all 0.2s;
  display: flex;
  align-items: center;
  justify-content: center;
}
.mc-add-btn:hover { transform: scale(1.1); box-shadow: 0 4px 12px rgba(194,59,34,0.4); }

/* ── Category Filter ── */
.section-head {
  font-size: 24px;
  font-weight: 700;
  margin: 30px 0 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.category-filter {
  display: flex;
  gap: 12px;
  margin-bottom: 32px;
  flex-wrap: wrap;
  background: white;
  padding: 12px 20px;
  border-radius: 50px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.filter-btn {
  padding: 8px 24px;
  border-radius: 40px;
  text-decoration: none;
  font-weight: 600;
  font-size: 14px;
  transition: 0.2s;
  background: #f5f5f5;
  color: var(--ink);
}
.filter-btn.active { background: var(--gochujang); color: white; }
.filter-btn:hover:not(.active) { background: #e0e0e0; }

/* ── Toast ── */
#toast {
  position: fixed;
  bottom: 24px;
  left: 50%;
  transform: translateX(-50%);
  background: var(--ink);
  color: white;
  padding: 12px 24px;
  border-radius: 8px;
  font-size: 14px;
  opacity: 0;
  transition: opacity 0.3s;
  z-index: 999;
  pointer-events: none;
}

/* ── Responsive ── */
@media (max-width: 768px) {
  .customer-body { flex-direction: column; }
  .cart-panel {
    width: 100%;
    height: auto;
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    max-height: 50vh;
    z-index: 100;
    box-shadow: 0 -4px 20px rgba(0,0,0,0.1);
  }
  .menu-area { padding: 20px; margin-bottom: 50vh; }
  .category-filter { border-radius: 16px; }
}
</style>
@endpush

@section('content')
<div class="customer-layout">

  {{-- ── Top Nav ── --}}
  <div class="top-menu-bar">
    <a href="{{ route('customer.menu') }}" class="tmb-logo">🍲 Seoul<em>Serenity</em></a>
    <div class="tmb-nav">
      <a href="{{ route('customer.home') }}"   class="tmb-nav-item {{ request()->routeIs('customer.home')   ? 'active' : '' }}">Beranda</a>
      <a href="{{ route('customer.menu') }}"   class="tmb-nav-item {{ request()->routeIs('customer.menu')   ? 'active' : '' }}">Menu</a>
      <a href="{{ route('customer.orders') }}" class="tmb-nav-item {{ request()->routeIs('customer.orders') ? 'active' : '' }}">Pesanan Saya</a>
      <a href="{{ route('customer.about') }}"  class="tmb-nav-item {{ request()->routeIs('customer.about')  ? 'active' : '' }}">Tentang Kami</a>
    </div>
    <div class="tmb-right">
      <a href="{{ route('customer.profile') }}" class="tmb-icon">👤</a>
    </div>
  </div>

  {{-- ── Hero ── --}}
  <div class="customer-hero">
    <div class="ch-pattern"></div>
    <div class="ch-text">
      <div class="ch-greeting">안녕하세요 — Selamat Datang, {{ auth()->user()->name ?? 'Pelanggan' }} 👋</div>
      <div class="ch-heading">Mau makan <span>apa</span><br>hari ini?</div>
      <div class="ch-stats">
        <div class="ch-stat">
          <div class="ch-stat-val">{{ isset($menus) ? $menus->count() : 0 }}</div>
          <div class="ch-stat-lbl">Menu tersedia</div>
        </div>
        <div style="width:1px;background:rgba(255,255,255,0.1);"></div>
        <div class="ch-stat">
          <div class="ch-stat-val">15–30 mnt</div>
          <div class="ch-stat-lbl">Estimasi siap</div>
        </div>
        <div style="width:1px;background:rgba(255,255,255,0.1);"></div>
        <div class="ch-stat">
          <div class="ch-stat-val">Rp 0</div>
          <div class="ch-stat-lbl">Minimum order</div>
        </div>
      </div>
    </div>
    <div class="ch-food">🍲</div>
  </div>

  {{-- ── Body ── --}}
  <div class="customer-body">

    {{-- ── Menu Area ── --}}
    <div class="menu-area">

      {{-- Category Filter --}}
      <div class="category-filter">
        <a href="{{ route('customer.menu') }}"                                        class="filter-btn {{ !request('kategori')                    ? 'active' : '' }}">🍽️ Semua</a>
        <a href="{{ route('customer.menu', ['kategori'=>'Sup & Jjigae']) }}"          class="filter-btn {{ request('kategori')=='Sup & Jjigae'     ? 'active' : '' }}">🍲 Sup & Jjigae</a>
        <a href="{{ route('customer.menu', ['kategori'=>'BBQ & Grill']) }}"           class="filter-btn {{ request('kategori')=='BBQ & Grill'      ? 'active' : '' }}">🥩 BBQ & Grill</a>
        <a href="{{ route('customer.menu', ['kategori'=>'Nasi & Bento']) }}"          class="filter-btn {{ request('kategori')=='Nasi & Bento'     ? 'active' : '' }}">🍚 Nasi & Bento</a>
        <a href="{{ route('customer.menu', ['kategori'=>'Mie & Ramyeon']) }}"         class="filter-btn {{ request('kategori')=='Mie & Ramyeon'    ? 'active' : '' }}">🍜 Mie & Ramyeon</a>
        <a href="{{ route('customer.menu', ['kategori'=>'Minuman']) }}"               class="filter-btn {{ request('kategori')=='Minuman'          ? 'active' : '' }}">🥤 Minuman</a>
        <a href="{{ route('customer.menu', ['kategori'=>'Snack']) }}"                 class="filter-btn {{ request('kategori')=='Snack'            ? 'active' : '' }}">🍢 Snack</a>
      </div>

      <div class="section-head">🍕 Semua Menu</div>

      @if(isset($menus) && $menus->count() > 0)
        <div class="menu-grid">
          @foreach($menus as $menu)
          <div class="menu-card">

            {{-- ── Gambar / Foto Menu ── --}}
            <div class="menu-card-img {{ (!$menu->image) ? ($menu->bg_class ?? 'bg-sup') : '' }}">

              @if($menu->image)
                {{-- Tampilkan foto asli --}}
                <img
                  src="{{ asset('images/menu/' . $menu->image) }}"
                  alt="{{ $menu->name }}"
                  loading="lazy"
                  onerror="this.parentElement.classList.add('{{ $menu->bg_class ?? 'bg-sup' }}'); this.style.display='none'; this.nextElementSibling.style.display='flex';"
                >
                {{-- Fallback emoji (hidden, muncul kalau foto error) --}}
                <div class="emoji-fallback" style="display:none; position:absolute; inset:0;">
                  {{ $menu->emoji ?? '🍽️' }}
                </div>
              @else
                {{-- Tidak ada foto, tampilkan emoji --}}
                <div class="emoji-fallback">
                  {{ $menu->emoji ?? '🍽️' }}
                </div>
              @endif

              {{-- Badge kategori di atas foto --}}
              <span class="cat-badge">{{ $menu->category }}</span>
            </div>

            {{-- ── Card Body ── --}}
            <div class="menu-card-body">
              <div class="mc-name">{{ $menu->name }}</div>
              <div class="mc-ko">{{ $menu->name_ko }}</div>
              <div class="mc-desc">{{ $menu->description }}</div>
              <div class="mc-footer">
                <div class="mc-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                <button
                  class="mc-add-btn"
                  title="Tambah ke keranjang"
                  onclick="addToCart({
                    id:    {{ $menu->id }},
                    name:  '{{ addslashes($menu->name) }}',
                    price: {{ $menu->price }},
                    emoji: '{{ $menu->emoji }}',
                    image: '{{ $menu->image ?? '' }}'
                  })"
                >+</button>
              </div>
            </div>

          </div>
          @endforeach
        </div>

      @else
        <div style="text-align:center;padding:60px;background:white;border-radius:20px;">
          <div style="font-size:64px;">🍽️</div>
          <h3>Menu tidak ditemukan</h3>
          <p style="margin-top:10px;">Silakan jalankan seeder untuk mengisi data menu:</p>
          <code style="background:#f0f0f0;padding:8px 16px;display:inline-block;margin-top:10px;border-radius:8px;">
            php artisan migrate:fresh --seed
          </code>
        </div>
      @endif
    </div>

    {{-- ── Cart Panel ── --}}
    <div class="cart-panel">
      <div class="cart-head">
        <div class="cart-title">🛒 Keranjang Belanja</div>
        <div class="cart-count" id="cart-count">0</div>
      </div>

      <div class="cart-items" id="cart-items">
        <div style="text-align:center;padding:40px 20px;color:var(--ash);">
          <div style="font-size:48px;margin-bottom:12px;">🛒</div>
          <div style="font-size:14px;">Keranjang masih kosong</div>
          <div style="font-size:12px;margin-top:6px;">Pilih menu untuk memulai pesanan</div>
        </div>
      </div>

      <div class="cart-footer" id="cart-footer" style="display:none;">
        <div class="cart-total-row"><span>Subtotal</span><span id="cart-subtotal">Rp 0</span></div>
        <div class="cart-total-row"><span>Biaya Kirim</span><span>Rp 10.000</span></div>
        <div class="cart-total-row"><span>Pajak (10%)</span><span id="cart-tax">Rp 0</span></div>
        <div class="divider"></div>
        <div class="cart-total-final">
          <span class="cart-total-label">Total</span>
          <span class="cart-total-amount" id="cart-total">Rp 0</span>
        </div>
        <button class="cart-checkout-btn" id="checkoutBtn" onclick="goToCheckout()">
          🎉 Checkout Sekarang
        </button>
      </div>
    </div>

  </div>{{-- end .customer-body --}}
</div>{{-- end .customer-layout --}}

<div id="toast"></div>

@push('scripts')
<script>
// ── Cart state ──
let cart = {};
const BASE_URL = '{{ asset('images/menu/') }}';

// ── Load & Save ──
function loadCart() {
  const saved = localStorage.getItem('seoul_cart');
  if (saved) cart = JSON.parse(saved);
  updateCart();
}
function saveCart() {
  localStorage.setItem('seoul_cart', JSON.stringify(cart));
  updateCart();
}

// ── Add to cart ──
function addToCart(item) {
  if (cart[item.id]) {
    cart[item.id].qty++;
  } else {
    cart[item.id] = { ...item, qty: 1 };
  }
  saveCart();
  showToast(`${item.name} ditambahkan ke keranjang! 🎉`);
}

// ── Render cart ──
function updateCart() {
  const itemsDiv   = document.getElementById('cart-items');
  const footer     = document.getElementById('cart-footer');
  const countSpan  = document.getElementById('cart-count');

  const items    = Object.values(cart).filter(i => i.qty > 0);
  const totalQty = items.reduce((s, i) => s + i.qty, 0);
  const subtotal = items.reduce((s, i) => s + i.price * i.qty, 0);
  const tax      = subtotal * 0.1;
  const delivery = 10000;
  const total    = subtotal + delivery + tax;

  countSpan.textContent = totalQty;

  if (items.length === 0) {
    itemsDiv.innerHTML = `
      <div style="text-align:center;padding:40px 20px;color:var(--ash);">
        <div style="font-size:48px;margin-bottom:12px;">🛒</div>
        <div style="font-size:14px;">Keranjang masih kosong</div>
        <div style="font-size:12px;margin-top:6px;">Pilih menu untuk memulai pesanan</div>
      </div>`;
    footer.style.display = 'none';
    return;
  }

  // Render setiap item — tampilkan foto kalau ada, fallback ke emoji
  let html = '';
  items.forEach(item => {
    const thumbContent = item.image
      ? `<img src="${BASE_URL}/${item.image}" alt="${item.name}"
              style="width:100%;height:100%;object-fit:cover;border-radius:12px;"
              onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
         <span style="display:none;font-size:28px;width:100%;height:100%;align-items:center;justify-content:center;">${item.emoji}</span>`
      : `<span style="font-size:28px;">${item.emoji}</span>`;

    html += `
      <div class="ci-row">
        <div class="ci-thumb">${thumbContent}</div>
        <div class="ci-info">
          <div class="ci-name">${item.name}</div>
          <div class="ci-price">Rp ${item.price.toLocaleString('id-ID')}</div>
          <div class="ci-qty-control">
            <button class="qty-btn" onclick="updateQty(${item.id}, -1)">−</button>
            <span class="qty-value">${item.qty}</span>
            <button class="qty-btn" onclick="updateQty(${item.id}, 1)">+</button>
            <button class="remove-btn" onclick="removeItem(${item.id})">Hapus</button>
          </div>
        </div>
        <div style="font-weight:600;color:var(--gochujang);white-space:nowrap;">
          Rp ${(item.price * item.qty).toLocaleString('id-ID')}
        </div>
      </div>`;
  });

  itemsDiv.innerHTML = html;
  footer.style.display = 'block';
  document.getElementById('cart-subtotal').innerHTML = `Rp ${subtotal.toLocaleString('id-ID')}`;
  document.getElementById('cart-tax').innerHTML      = `Rp ${tax.toLocaleString('id-ID')}`;
  document.getElementById('cart-total').innerHTML    = `Rp ${total.toLocaleString('id-ID')}`;
}

// ── Qty controls ──
function updateQty(id, delta) {
  if (!cart[id]) return;
  cart[id].qty += delta;
  if (cart[id].qty <= 0) delete cart[id];
  saveCart();
}
function removeItem(id) {
  delete cart[id];
  saveCart();
  showToast('Item dihapus dari keranjang');
}

// ── Checkout ──
function goToCheckout() {
  const items = Object.values(cart).filter(i => i.qty > 0);
  if (items.length === 0) { showToast('Keranjang masih kosong!'); return; }
  sessionStorage.setItem('checkout_cart', JSON.stringify(cart));
  window.location.href = '{{ route("customer.checkout") }}';
}

// ── Toast ──
function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.style.opacity = '1';
  setTimeout(() => { t.style.opacity = '0'; }, 2000);
}

// ── Init ──
loadCart();
</script>
@endpush

@endsection