<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$pageTitle = 'Hubungi Kami - ' . $config['app_name'];
require __DIR__ . '/partials/header.php';
?>

<div style="background:var(--primary-light);padding:60px 0;margin-bottom:60px">
    <div class="container" style="text-align:center">
        <h1 style="font-size:2.5rem;margin-bottom:16px">Hubungi Kami</h1>
        <p style="font-size:1.1rem;opacity:0.8">Kami siap membantu pesanan dan pertanyaan Anda.</p>
    </div>
</div>

<div class="container">
    <div class="split">
        <div class="stack">
            <div class="card">
                <h2 style="margin-bottom:24px;font-size:1.5rem">Informasi Kontak</h2>
                <div class="stack">
                    <div class="row">
                        <div style="display:flex;align-items:center;gap:16px">
                            <div style="background:var(--primary-light);padding:10px;border-radius:50%;color:var(--primary)">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            </div>
                            <div>
                                <div class="muted">WhatsApp / Telepon</div>
                                <div style="font-weight:600;font-size:1.1rem">0821-3892-6900</div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div style="display:flex;align-items:center;gap:16px">
                            <div style="background:var(--primary-light);padding:10px;border-radius:50%;color:var(--primary)">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                            </div>
                            <div>
                                <div class="muted">Instagram</div>
                                <div style="font-weight:600;font-size:1.1rem">@mffzzaa_</div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div style="display:flex;align-items:center;gap:16px">
                            <div style="background:var(--primary-light);padding:10px;border-radius:50%;color:var(--primary)">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            </div>
                            <div>
                                <div class="muted">Lokasi</div>
                                <div style="font-weight:600;font-size:1.1rem">Semarang, Indonesia</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2 style="margin-bottom:24px;font-size:1.5rem">Jam Operasional</h2>
                <div class="stack">
                    <div class="row"><div class="muted">Senin – Jumat</div><div style="font-weight:600">08:00 – 20:00</div></div>
                    
                    <div class="row"><div class="muted">Sabtu – Minggu</div><div style="font-weight:600">09:00 – 18:00</div></div>
                </div>
            </div>
        </div>

        <div class="card" style="padding:40px">
            <h2 style="margin-bottom:24px;font-size:1.8rem;text-align:center">Kirim Pesan</h2>
            <form id="contactForm" action="#" method="POST" onsubmit="return validateContactForm(event)">
                <div class="stack" style="gap:20px">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <div class="input-wrapper">
                            <input type="text" id="contactName" class="input" placeholder="Masukkan nama Anda">
                            <span class="input-icon">👤</span>
                        </div>
                        <small class="error-msg">Nama wajib diisi</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <div class="input-wrapper">
                            <input type="email" id="contactEmail" class="input" placeholder="alamat@email.com">
                            <span class="input-icon">✉️</span>
                        </div>
                        <small class="error-msg">Email tidak valid</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pesan</label>
                        <textarea id="contactMessage" class="input" rows="5" placeholder="Tulis pesan Anda di sini..."></textarea>
                        <small class="error-msg">Pesan wajib diisi</small>
                    </div>
                    <button type="submit" class="btn primary full-width">Kirim Pesan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function validateContactForm(e) {
    e.preventDefault();
    let isValid = true;
    
    const name = document.getElementById('contactName');
    const email = document.getElementById('contactEmail');
    const msg = document.getElementById('contactMessage');
    
    // Reset errors
    document.querySelectorAll('.error-msg').forEach(el => el.style.display = 'none');
    
    if (!name.value.trim()) {
        name.nextElementSibling.style.display = 'block';
        isValid = false;
    }
    
    if (!email.value.trim() || !email.value.includes('@')) {
        email.nextElementSibling.style.display = 'block';
        isValid = false;
    }
    
    if (!msg.value.trim()) {
        msg.nextElementSibling.style.display = 'block';
        isValid = false;
    }
    
    if (isValid) {
        // Format WhatsApp message
        const phoneNumber = '6282138926900'; // D'Is Bakery WhatsApp
        const text = `Halo D'Is Bakery, perkenalkan saya ${name.value}.\n\nEmail: ${email.value}\n\nPesan:\n${msg.value}`;
        const encodedText = encodeURIComponent(text);
        const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodedText}`;
        
        // Open WhatsApp
        // Using window.location.href is often more reliable for triggering apps on mobile
        window.location.href = whatsappUrl;
        
        // Optional: Show success message or reset form
        // alert('Mengarahkan ke WhatsApp...');
        e.target.reset();
    }
    
    return false;
}
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>
