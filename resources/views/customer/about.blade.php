@extends('layouts.app')
@section('title', 'Tentang Kami — Seoul Serenity')

@section('content')

    <!-- Hero Section -->
    <div class="customer-hero">
        <div class="ch-pattern"></div>
        <div class="ch-text">
            <div class="ch-greeting">안녕하세요 — Tentang Kami 👋</div>
            <div class="ch-heading">Kenali <span>Seoul Serenity</span><br>lebih dekat</div>
            <div class="ch-stats">
                <div class="ch-stat">
                    <div class="ch-stat-val">2024</div>
                    <div class="ch-stat-lbl">Tahun Berdiri</div>
                </div>
                <div style="width:1px;background:rgba(255,255,255,0.1);"></div>
                <div class="ch-stat">
                    <div class="ch-stat-val">50+</div>
                    <div class="ch-stat-lbl">Menu</div>
                </div>
                <div style="width:1px;background:rgba(255,255,255,0.1);"></div>
                <div class="ch-stat">
                    <div class="ch-stat-val">1000+</div>
                    <div class="ch-stat-lbl">Pelanggan</div>
                </div>
            </div>
        </div>
        <div class="ch-food">🇰🇷</div>
    </div>

    <!-- Main Content -->
    <div style="max-width:1200px; margin:40px auto; padding:0 20px;">
        <div style="text-align:center; margin-bottom:50px;">
            <div style="font-size:80px;">🇰🇷❤️🇮🇩</div>
            <h1 style="font-family:var(--font-display); font-size:48px; margin-top:20px;">Tentang Seoul Serenity</h1>
            <p style="color:var(--ash); font-size:18px;">Jembatan rasa antara Korea dan Indonesia</p>
        </div>
        
        <div style="background:white; border-radius:32px; padding:40px; margin-bottom:30px; box-shadow:var(--shadow);">
            <h3>🌶️ Cerita Kami</h3>
            <p style="line-height:1.8; margin-top:15px; color:var(--ink);">
                Seoul Serenity lahir dari kecintaan terhadap kuliner Korea yang autentik. 
                Kami menghadirkan cita rasa sejati Seoul dengan sentuhan keramahan Indonesia. 
                Setiap menu kami masak dengan resep turun-temurun dan bahan-bahan berkualitas.
            </p>
            <p style="line-height:1.8; margin-top:15px; color:var(--ash);">
                Berawal dari perjalanan kuliner Chef kami ke Seoul, kami terinspirasi untuk 
                membawa pulang cita rasa yang autentik dan membagikannya kepada pecinta kuliner 
                di Indonesia. Setiap hidangan disiapkan dengan penuh dedikasi dan cinta, 
                menggunakan resep asli dari Korea.
            </p>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:24px; margin-bottom:40px;">
            <div style="background:white; border-radius:24px; padding:30px; text-align:center; box-shadow:var(--shadow); transition:transform 0.3s;">
                <div style="font-size:48px; margin-bottom:15px;">👨‍🍳</div>
                <h4>Chef Berpengalaman</h4>
                <p style="font-size:13px; color:var(--ash); margin-top:10px;">Chef Korea dengan pengalaman 10+ tahun di restoran bintang Michelin</p>
            </div>
            <div style="background:white; border-radius:24px; padding:30px; text-align:center; box-shadow:var(--shadow); transition:transform 0.3s;">
                <div style="font-size:48px; margin-bottom:15px;">🌿</div>
                <h4>Bahan Berkualitas</h4>
                <p style="font-size:13px; color:var(--ash); margin-top:10px;">Bahan-bahan segar dan rempah asli impor langsung dari Korea</p>
            </div>
            <div style="background:white; border-radius:24px; padding:30px; text-align:center; box-shadow:var(--shadow); transition:transform 0.3s;">
                <div style="font-size:48px; margin-bottom:15px;">⭐</div>
                <h4>Kepuasan Pelanggan</h4>
                <p style="font-size:13px; color:var(--ash); margin-top:10px;">Rating 4.9/5 dari 1000+ pelanggan yang sudah menikmati hidangan kami</p>
            </div>
        </div>

        <div style="background:linear-gradient(135deg, var(--ink) 0%, #2d2d2d 100%); border-radius:32px; padding:40px; margin-bottom:30px; text-align:center; color:white;">
            <div style="font-size:48px; margin-bottom:20px;">🏆</div>
            <h3 style="margin-bottom:15px;">Penghargaan & Sertifikasi</h3>
            <div style="display:flex; justify-content:center; gap:30px; flex-wrap:wrap; margin-top:30px;">
                <div style="text-align:center;">
                    <div style="font-size:30px;">🥇</div>
                    <p style="font-size:12px; margin-top:5px;">Best Korean Restaurant 2024</p>
                </div>
                <div style="text-align:center;">
                    <div style="font-size:30px;">✅</div>
                    <p style="font-size:12px; margin-top:5px;">Halal Certified</p>
                </div>
                <div style="text-align:center;">
                    <div style="font-size:30px;">🔰</div>
                    <p style="font-size:12px; margin-top:5px;">Food Safety Grade A</p>
                </div>
            </div>
        </div>

        <div style="text-align:center; margin-top:40px;">
            <a href="{{ route('customer.menu') }}" class="btn-red" style="padding:14px 40px; font-size:16px;">
                🍽️ Lihat Menu Kami
            </a>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.customer-layout {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

.btn-red {
    background: var(--gochujang);
    color: white;
    border: none;
    padding: 10px 24px;
    border-radius: 40px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    transition: 0.2s;
    cursor: pointer;
}

.btn-red:hover {
    background: #a32e18;
    transform: translateY(-2px);
}

/* Responsive */
@media (max-width: 768px) {
    .top-menu-bar {
        flex-direction: column;
        align-items: stretch;
    }
    .tmb-nav {
        justify-content: center;
    }
    .ch-heading {
        font-size: 32px;
    }
}
</style>
@endpush