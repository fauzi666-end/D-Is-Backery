<?php
declare(strict_types=1);
?>
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-col">
            <h3 class="footer-brand"><?= e($config['app_name']) ?></h3>
            <p class="muted">Menyediakan aneka roti dan kue segar setiap hari dengan bahan-bahan pilihan berkualitas premium. Kelezatan di setiap gigitan.</p>
        </div>
        
        <div class="footer-col">
            <h3 class="footer-heading">Menu</h3>
            <ul class="footer-links">
                <li><a href="<?= e(base_url('/index.php')) ?>">Katalog Produk</a></li>
                <li><a href="<?= e(base_url('/track_order.php')) ?>">Lacak Pesanan</a></li>
                <li><a href="<?= e(base_url('/about.php')) ?>">Tentang Kami</a></li>
                <li><a href="<?= e(base_url('/contact.php')) ?>">Hubungi Kami</a></li>
            </ul>
        </div>
        
        <div class="footer-col">
            <h3 class="footer-heading">Hubungi Kami</h3>
            <ul class="footer-links">
                <li><a href="https://wa.me/6282138926900" target="_blank">WhatsApp: 0821-3892-6900</a></li>
                <li><a href="https://www.instagram.com/mffzzaa_?igsh=MXYwYmRvYjN3dzFxMg%3D%3D&utm_source=qr" target="_blank">Instagram: @mffzzaa_</a></li>
            </ul>
            
            <div class="social-links">
                <a href="https://wa.me/6282138926900" target="_blank" class="social-btn" aria-label="WhatsApp">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                </a>
                <a href="https://www.instagram.com/mffzzaa_?igsh=MXYwYmRvYjN3dzFxMg%3D%3D&utm_source=qr" target="_blank" class="social-btn" aria-label="Instagram">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                </a>
            </div>
        </div>
    </div>
    
    <div class="container copyright">
        <p>&copy; <?= date('Y') ?> <?= e($config['app_name']) ?>. All rights reserved.</p>
    </div>
</footer>
<script src="<?= e(base_url('/assets/js/app.js')) ?>" defer></script>
</body>
</html>
