<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$pageTitle = 'Tentang Kami - ' . $config['app_name'];
require __DIR__ . '/partials/header.php';
?>

<!-- About Hero -->
<div style="background:var(--text-dark);color:white;padding:80px 24px;text-align:center;margin-bottom:60px;border-radius:0 0 var(--radius-lg) var(--radius-lg)">
    <h1 style="font-size:3rem;margin-bottom:16px;color:white">Tentang D'Is Bakery</h1>
    <p style="font-size:1.2rem;opacity:0.9;max-width:700px;margin:0 auto">Membawa kehangatan dan rasa otentik ke meja makan Anda sejak 2024.</p>
</div>

<div class="container">
    <div class="story-section">
        <div class="story-content">
            <span class="story-subtitle">EST. 2024</span>
            <h2 class="story-title">Cerita Kami</h2>
            <div class="story-text">
                <p>
                    <strong>D'Is Bakery</strong> bermula dari sebuah dapur kecil dengan impian besar: menyajikan roti dan kue berkualitas premium yang bisa dinikmati oleh semua orang. Kami percaya bahwa setiap gigitan harus membawa kebahagiaan.
                </p>
                <p>
                    Menggunakan bahan-bahan pilihan tanpa pengawet buatan, setiap produk kami dibuat dengan teknik artisan yang menjaga keaslian rasa dan tekstur. Dari croissant yang renyah hingga kue tart yang lembut, semuanya dibuat segar setiap hari.
                </p>
            </div>
            <div style="margin-top:32px">
                <a class="btn primary" href="<?= e(base_url('/index.php')) ?>">Lihat Menu Kami</a>
            </div>
        </div>
        <div class="story-image">
            <div class="image-frame">
                <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=800&q=80" alt="Freshly baked bread">
            </div>
        </div>
    </div>

    <div style="margin-bottom:80px">
        <h2 style="text-align:center;margin-bottom:40px;font-size:2rem">Nilai-Nilai Kami</h2>
        <div class="grid" style="grid-template-columns:repeat(auto-fit, minmax(300px, 1fr))">
            <div class="card" style="padding:40px 24px;text-align:center">
                <div style="font-size:3rem;margin-bottom:16px">❤️</div>
                <h3>Dibuat dengan Cinta</h3>
                <p class="muted">Setiap adonan diuleni dan dipanggang dengan penuh perhatian dan kasih sayang.</p>
            </div>
            <div class="card" style="padding:40px 24px;text-align:center">
                <div style="font-size:3rem;margin-bottom:16px">🌿</div>
                <h3>Bahan Alami</h3>
                <p class="muted">Kami hanya menggunakan bahan-bahan alami terbaik tanpa pengawet buatan.</p>
            </div>
            <div class="card" style="padding:40px 24px;text-align:center">
                <div style="font-size:3rem;margin-bottom:16px">✨</div>
                <h3>Selalu Segar</h3>
                <p class="muted">Produk kami dipanggang setiap pagi untuk memastikan kesegaran maksimal.</p>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
