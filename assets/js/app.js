function $(selector, root = document) {
  return root.querySelector(selector);
}

function $all(selector, root = document) {
  return Array.from(root.querySelectorAll(selector));
}

function isDigits(value) {
  return /^[0-9]+$/.test(value);
}

function setFieldError(field, message) {
  field.setAttribute('aria-invalid', 'true');
  let el = field.parentElement?.querySelector('.field-error');
  if (!el) {
    el = document.createElement('div');
    el.className = 'field-error';
    el.style.marginTop = '6px';
    el.style.color = 'rgba(255,107,107,.95)';
    el.style.fontSize = '.9rem';
    field.parentElement?.appendChild(el);
  }
  el.textContent = message;
}

function clearFieldError(field) {
  field.removeAttribute('aria-invalid');
  const el = field.parentElement?.querySelector('.field-error');
  if (el) el.remove();
}

function validateCheckoutForm(form) {
  const name = $('#customer_name', form);
  const phone = $('#customer_phone', form);
  const email = $('#customer_email', form);
  const address = $('#customer_address', form);
  
  // Radio groups
  const shippingMethod = form.querySelector('input[name="shipping_method"]:checked');
  const paymentMethod = form.querySelector('input[name="payment_method"]:checked');

  // Clear previous errors
  const inputs = form.querySelectorAll('input, textarea, select, .payment-grid');
  inputs.forEach(el => clearFieldError(el));

  let ok = true;

  if (name && name.value.trim().length < 3) {
    ok = false;
    setFieldError(name, 'Nama minimal 3 karakter.');
  }

  if (phone) {
    const v = phone.value.trim().replace(/\s+/g, '');
    phone.value = v;
    if (v.length < 9 || v.length > 15 || !isDigits(v)) {
      ok = false;
      setFieldError(phone, 'No HP harus 9–15 digit angka.');
    }
  }

  if (email && email.value.trim() !== '') {
    const v = email.value.trim();
    const okEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
    if (!okEmail) {
      ok = false;
      setFieldError(email, 'Email tidak valid.');
    }
  }

  const allowedPayment = [
    'cod', 'transfer', 'transfer_bca', 'transfer_bri', 'transfer_bni', 'transfer_mandiri',
    'ewallet', 'qris', 'gopay', 'ovo', 'dana', 'shopeepay'
  ];

  if (!paymentMethod) {
    ok = false;
    const grid = form.querySelector('.payment-grid');
    if (grid) setFieldError(grid, 'Pilih metode pembayaran.');
  } else if (!allowedPayment.includes(paymentMethod.value)) {
    ok = false;
    const grid = form.querySelector('.payment-grid');
    if (grid) setFieldError(grid, 'Metode pembayaran tidak valid.');
  }

  if (shippingMethod && address) {
    const ship = shippingMethod.value;
    const addr = address.value.trim();
    if (ship === 'delivery' && addr.length < 10) {
      ok = false;
      setFieldError(address, 'Alamat minimal 10 karakter untuk delivery.');
    }
    // If pickup, address is optional or ignored, handled in toggleAddress
  }

  return ok;
}

document.addEventListener('DOMContentLoaded', () => {
  const checkoutForm = $('#checkout-form');
  if (checkoutForm) {
    checkoutForm.addEventListener('submit', (e) => {
      if (!validateCheckoutForm(checkoutForm)) {
        e.preventDefault();
        // Scroll to first error
        const firstError = checkoutForm.querySelector('[aria-invalid="true"]');
        if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
    });

    const shipRadios = checkoutForm.querySelectorAll('input[name="shipping_method"]');
    const addrLabel = checkoutForm.querySelector('label[for="customer_address"]');
    const addr = $('#customer_address', checkoutForm);
    const shippingFeeEl = $('#shipping-fee');
    const grandTotalEl = $('#grand-total');

    const formatRupiah = (amount) => {
      const n = Number(amount || 0);
      const v = Number.isFinite(n) ? Math.max(0, Math.round(n)) : 0;
      return `Rp ${v.toLocaleString('id-ID')}`;
    };

    const toggleAddress = () => {
      const ship = checkoutForm.querySelector('input[name="shipping_method"]:checked');
      if (!ship || !addr) return;
      
      const isDelivery = ship.value === 'delivery';
      addr.disabled = !isDelivery;
      if (addrLabel) {
        addrLabel.textContent = isDelivery ? 'Alamat (wajib untuk Delivery)' : 'Alamat (tidak diperlukan untuk Ambil di Toko)';
      }
      if (!isDelivery) {
        addr.value = '';
        clearFieldError(addr);
      }
      
      // Update totals
      if (!shippingFeeEl || !grandTotalEl) return;
      const baseTotal = Number(grandTotalEl.getAttribute('data-base-total') || '0');
      const feeDelivery = Number(shippingFeeEl.getAttribute('data-fee-delivery') || '0');
      const fee = isDelivery ? feeDelivery : 0;
      shippingFeeEl.textContent = formatRupiah(fee);
      grandTotalEl.textContent = formatRupiah(baseTotal + fee);
    };

    shipRadios.forEach(r => r.addEventListener('change', toggleAddress));
    toggleAddress(); // Init

    // Payment Info Logic
    const paymentRadios = checkoutForm.querySelectorAll('input[name="payment_method"]');
    const paymentInfo = document.getElementById('payment-info');
    
    const paymentDescriptions = {
        'transfer_bca': 'Silakan transfer ke BCA <strong>123-456-7890</strong> a.n. D\'Is Backery. Pesanan akan diproses setelah bukti transfer diterima.',
        'transfer_bri': 'Silakan transfer ke BRI <strong>1234-01-000000-50-0</strong> a.n. D\'Is Backery.',
        'transfer_mandiri': 'Silakan transfer ke Mandiri <strong>123-00-0000000-0</strong> a.n. D\'Is Backery.',
        'qris': 'Scan QRIS yang akan muncul setelah Anda menyelesaikan pesanan.',
        'gopay': 'Silakan lakukan pembayaran via GoPay ke nomor <strong>0821-3892-6900</strong>.',
        'shopeepay': 'Silakan lakukan pembayaran via ShopeePay ke nomor <strong>0821-3892-6900</strong>.',
        'cod': 'Pembayaran dilakukan tunai saat kurir tiba di lokasi Anda. Pastikan uang pas.'
    };

    paymentRadios.forEach(radio => {
        radio.addEventListener('change', () => {
            const val = radio.value;
            if (paymentDescriptions[val] && paymentInfo) {
                paymentInfo.innerHTML = paymentDescriptions[val];
                paymentInfo.style.display = 'block';
            } else if (paymentInfo) {
                paymentInfo.style.display = 'none';
            }
        });
    });
  }

  $all('[data-qty]').forEach((input) => {
    input.addEventListener('change', () => {
      const min = Number(input.min || 1);
      const max = input.max ? Number(input.max) : null;
      let v = Number(input.value || min);
      if (!Number.isFinite(v) || v < min) v = min;
      if (max !== null && Number.isFinite(max) && v > max) v = max;
      input.value = String(v);
    });
  });

  // Search Autocomplete
  const searchInput = $('#search-input');
  const searchResults = $('#search-results');
  let debounceTimer;

  if (searchInput && searchResults) {
    // Submit on Enter for reliability across devices
    searchInput.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        const form = searchInput.closest('form');
        if (form) form.submit();
      }
    });

    searchInput.addEventListener('input', (e) => {
      clearTimeout(debounceTimer);
      const q = e.target.value.trim();
      
      if (q.length < 2) {
        searchResults.classList.remove('show');
        searchResults.innerHTML = '';
        return;
      }

      debounceTimer = setTimeout(async () => {
        try {
          const endpoint = (window.API_SEARCH || '/api/search.php') + `?q=${encodeURIComponent(q)}`;
          const res = await fetch(endpoint);
          if (!res.ok) throw new Error('Search failed');
          const data = await res.json();
          
          if (data.length > 0) {
            searchResults.innerHTML = data.map(item => `
              <a href="${item.url}" class="search-item">
                ${item.image ? `<img src="${item.image}" alt="${item.name}">` : '<div style="width:40px;height:40px;background:#eee;display:flex;align-items:center;justify-content:center;border-radius:4px">🍰</div>'}
                <div class="search-item-info">
                  <div class="search-item-name">${item.name}</div>
                  <div class="search-item-price">Rp ${item.price.toLocaleString('id-ID')}</div>
                </div>
              </a>
            `).join('');
            searchResults.classList.add('show');
          } else {
            searchResults.innerHTML = `
              <div class="search-item">
                <div class="search-item-info" style="text-align:center;color:var(--muted)">
                  Produk tidak ditemukan
                </div>
              </div>
            `;
            searchResults.classList.add('show');
          }
        } catch (err) {
          console.error(err);
        }
      }, 300);
    });

    // Close when clicking outside
    document.addEventListener('click', (e) => {
      if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
        searchResults.classList.remove('show');
      }
    });

    // Show results again if focused and has value
    searchInput.addEventListener('focus', () => {
      if (searchInput.value.trim().length >= 2 && searchResults.children.length > 0) {
        searchResults.classList.add('show');
      }
    });
  }
});
