<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$pageTitle = 'Checkout - ' . $config['app_name'];

$cart = cart_get();
if (!$cart) {
    flash_set('error', 'Keranjang masih kosong.');
    redirect('/cart.php');
}

$ids = array_keys($cart);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT id, name, price, stock FROM products WHERE id IN ($placeholders) AND is_active = 1");
$stmt->execute($ids);
$products = $stmt->fetchAll();

$byId = [];
foreach ($products as $p) {
    $byId[(int)$p['id']] = $p;
}

$lines = [];
$grandTotal = 0;
foreach ($cart as $productId => $qty) {
    if (!isset($byId[$productId])) {
        continue;
    }
    $p = $byId[$productId];
    $q = (int)$qty;
    $unit = (int)$p['price'];
    $sub = $unit * $q;
    $grandTotal += $sub;
    $lines[] = [
        'product' => $p,
        'qty' => $q,
        'subtotal' => $sub,
    ];
}

if (!$lines) {
    flash_set('error', 'Produk dalam keranjang tidak valid.');
    cart_clear();
    redirect('/cart.php');
}

require __DIR__ . '/partials/header.php';

$error = flash_get('error');
if ($error) {
    echo '<div class="container"><div class="notice error" style="margin-top:20px">' . e($error) . '</div></div>';
}
?>

<div class="container" style="margin-top:40px;margin-bottom:80px">
    <h1 class="page-title" style="text-align:left;margin-bottom:32px">Checkout</h1>
    
    <div class="split" style="gap:40px;grid-template-columns:2fr 1fr">
        <div class="stack">
            <div class="card">
                <h2 style="margin:0 0 32px">Data Pengiriman</h2>
                <form id="checkout-form" action="<?= e(base_url('/place_order.php')) ?>" method="post" class="stack" style="gap:32px">
                    <?= csrf_field() ?>
                    
                    <div class="split" style="gap:32px;grid-template-columns:1fr 1fr">
                        <div>
                            <label for="customer_name" style="display:block;margin-bottom:12px;font-weight:600;color:var(--text-dark)">Nama Lengkap</label>
                            <input class="input" id="customer_name" name="customer_name" required minlength="3" placeholder="Nama Penerima" style="padding:12px">
                        </div>
                        <div>
                            <label for="customer_phone" style="display:block;margin-bottom:12px;font-weight:600;color:var(--text-dark)">No. WhatsApp</label>
                            <input class="input" id="customer_phone" name="customer_phone" required inputmode="numeric" placeholder="08xx-xxxx-xxxx" style="padding:12px">
                        </div>
                    </div>

                    <div>
                        <label for="customer_email" style="display:block;margin-bottom:12px;font-weight:600;color:var(--text-dark)">Email (Opsional)</label>
                        <input class="input" id="customer_email" name="customer_email" type="email" placeholder="Untuk bukti pembayaran" style="padding:12px">
                    </div>

                    <div>
                        <label style="display:block;margin-bottom:16px;font-weight:600;color:var(--text-dark)">Metode Pengiriman</label>
                        <div class="grid" style="grid-template-columns:1fr 1fr;gap:24px">
                            <label class="radio-card">
                                <input type="radio" name="shipping_method" value="delivery" checked>
                                <div class="radio-card-content">
                                    <span class="icon">🚚</span>
                                    <div>
                                        <span class="radio-title">Delivery</span>
                                        <span class="radio-desc">Dikirim kurir toko</span>
                                    </div>
                                </div>
                            </label>
                            <label class="radio-card">
                                <input type="radio" name="shipping_method" value="pickup">
                                <div class="radio-card-content">
                                    <span class="icon">🏪</span>
                                    <div>
                                        <span class="radio-title">Ambil di Toko</span>
                                        <span class="radio-desc">Ambil sendiri</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label style="display:block;margin-bottom:8px;font-weight:600">Alamat Lengkap</label>
                        <textarea class="input" id="customer_address" name="customer_address" rows="3" placeholder="Nama Jalan, No. Rumah, Kelurahan, Kecamatan..." required></textarea>
                    </div>

                    <div>
                        <label style="display:block;margin-bottom:8px;font-weight:600">Metode Pembayaran</label>
                        <div class="payment-grid">
                            <label class="payment-card">
                                <input type="radio" name="payment_method" value="transfer_bca" required>
                                <span class="payment-icon">🏦</span>
                                <span class="payment-label">BCA</span>
                            </label>
                            <label class="payment-card">
                                <input type="radio" name="payment_method" value="transfer_bri">
                                <span class="payment-icon">🏦</span>
                                <span class="payment-label">BRI</span>
                            </label>
                            <label class="payment-card">
                                <input type="radio" name="payment_method" value="transfer_mandiri">
                                <span class="payment-icon">🏦</span>
                                <span class="payment-label">Mandiri</span>
                            </label>
                            <label class="payment-card">
                                <input type="radio" name="payment_method" value="qris">
                                <span class="payment-icon">📱</span>
                                <span class="payment-label">QRIS</span>
                            </label>
                            <label class="payment-card">
                                <input type="radio" name="payment_method" value="gopay">
                                <span class="payment-icon">🟢</span>
                                <span class="payment-label">GoPay</span>
                            </label>
                            <label class="payment-card">
                                <input type="radio" name="payment_method" value="shopeepay">
                                <span class="payment-icon">🟠</span>
                                <span class="payment-label">ShopeePay</span>
                            </label>
                            <label class="payment-card">
                                <input type="radio" name="payment_method" value="cod">
                                <span class="payment-icon">💵</span>
                                <span class="payment-label">COD</span>
                            </label>
                        </div>
                        <div id="payment-info" class="notice" style="margin-top:16px;display:none;background:#f0f7ff;border-color:#cce5ff;color:#004085"></div>
                    </div>
                </form>
            </div>
        </div>

        <div class="stack">
            <div class="card" style="background:#FFFBF5;border:1px solid var(--primary-light);position:sticky;top:100px">
                <h3 style="margin-bottom:24px">Ringkasan Pesanan</h3>
                <div class="stack" style="margin-bottom:24px">
                    <?php foreach ($lines as $line): ?>
                        <div class="row" style="font-size:0.95rem">
                            <div>
                                <div style="font-weight:600"><?= e((string)$line['product']['name']) ?></div>
                                <div class="muted"><?= (int)$line['qty'] ?> x <?= e(money((int)$line['product']['price'])) ?></div>
                            </div>
                            <div style="font-weight:600"><?= e(money((int)$line['subtotal'])) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <hr style="border:0;border-top:1px dashed var(--primary-light);margin:0 0 16px">
                
                <div class="row">
                    <div class="muted">Subtotal</div>
                    <div style="font-weight:600"><?= e(money($grandTotal)) ?></div>
                </div>
                <div class="row" style="margin-top:8px">
                    <div class="muted">Ongkir (Est.)</div>
                    <div style="font-weight:600">Menyesuaikan</div>
                </div>
                
                <hr style="border:0;border-top:1px solid var(--primary-light);margin:16px 0">
                
                <div class="row">
                    <div style="font-weight:700;font-size:1.1rem">Total Sementara</div>
                    <div class="price" style="font-size:1.4rem"><?= e(money($grandTotal)) ?></div>
                </div>

                <div style="margin-top:24px">
                    <button type="submit" form="checkout-form" class="btn primary" style="width:100%;justify-content:center;padding:16px">
                        Buat Pesanan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const radioCards = document.querySelectorAll('.radio-card');

    function updateCheckedState() {
        radioCards.forEach(card => {
            const input = card.querySelector('input[type="radio"]');
            if (input && input.checked) {
                card.classList.add('is-checked');
            } else {
                card.classList.remove('is-checked');
            }
        });
    }

    radioCards.forEach(card => {
        card.addEventListener('click', () => {
            const input = card.querySelector('input[type="radio"]');
            if (input) {
                // Uncheck other radios in the same group
                document.querySelectorAll(`input[name="${input.name}"]`).forEach(radio => {
                    radio.checked = false;
                });
                input.checked = true;
                updateCheckedState();
            }
        });
    });

    // Initial state update on page load
    updateCheckedState();
});
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>
