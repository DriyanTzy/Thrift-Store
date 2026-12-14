@extends('layouts.app')

@push('styles')
<style>
    .cart-container {
        max-width: 1200px;
        margin: 0 auto;
        padding-bottom: 3rem;
    }

    .cart-grid {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 2rem;
        align-items: flex-start;
    }

    @media (max-width: 992px) {
        .cart-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Custom Checkbox */
    .rp-custom-check {
        appearance: none;
        -webkit-appearance: none;
        width: 22px;
        height: 22px;
        border: 2px solid #CBD5E1;
        border-radius: 6px;
        background: #FFFFFF;
        cursor: pointer;
        display: inline-grid;
        place-content: center;
        transition: all 0.2s;
        margin: 0;
        flex-shrink: 0;
    }

    .rp-custom-check:checked {
        background: #000000;
        border-color: #000000;
    }

    .rp-custom-check:checked::before {
        content: "\f00c";
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        font-size: 11px;
        color: #FFFFFF;
    }

    .promo-input-box {
        width: 100%;
        border: 1.5px dashed #CBD5E1;
        border-radius: 14px;
        padding: 0.85rem 1.1rem;
        font-size: 0.9rem;
        color: #0F172A;
        background: #FFFFFF;
        outline: none;
        transition: all 0.2s;
    }

    .promo-input-box:focus {
        border-color: #000000;
        border-style: solid;
    }
</style>
@endpush

@section('content')
<div class="cart-container">

    <div class="cart-grid">
        <!-- Left: Cart Items Card -->
        <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 24px; overflow: hidden; box-shadow: 0 4px 25px rgba(0,0,0,0.02);">
            <div style="padding: 2rem 2.25rem 1.25rem 2.25rem;">
                <h1 style="font-size: 1.85rem; font-weight: 800; color: #000000; margin: 0 0 0.35rem 0; letter-spacing: -0.5px;">Keranjang</h1>
                <p id="cart-summary-text" style="font-size: 0.85rem; color: #64748B; margin: 0; font-weight: 500;">0 produk dari 0 toko</p>
            </div>

            <!-- List by Store / Items container -->
            <div id="cart-page-items-container">
                <!-- Dynamically rendered by JS -->
            </div>
        </div>

        <!-- Right: Ringkasan Belanja Box -->
        <div style="background: #FFFFFF; border: 1.5px solid #E2E8F0; border-radius: 24px; padding: 2rem; box-shadow: 0 4px 25px rgba(0,0,0,0.02);">
            <h2 style="font-size: 1.3rem; font-weight: 800; color: #000000; margin: 0 0 1.5rem 0; letter-spacing: -0.3px;">Ringkasan Belanja</h2>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.85rem; font-size: 0.95rem;">
                <span id="subtotal-label" style="color: #64748B; font-weight: 500;">Subtotal (0 barang)</span>
                <span id="subtotal-value" style="font-weight: 800; color: #000000;">Rp 0</span>
            </div>

            <div id="cart-discount-row" style="display: none; justify-content: space-between; align-items: center; margin-bottom: 0.85rem; font-size: 0.92rem;">
                <span id="cart-discount-label" style="color: #16A34A; font-weight: 700;">Diskon Barang</span>
                <span id="cart-discount-value" style="font-weight: 800; color: #16A34A;">-Rp 0</span>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; font-size: 0.95rem;">
                <span style="color: #64748B; font-weight: 500;">Ongkos kirim</span>
                <span id="shipping-value" style="font-weight: 800; color: #000000;">Rp 12.000</span>
            </div>

            <!-- Promo Code Input -->
            <div style="margin-bottom: 1.5rem;">
                <div style="position: relative;">
                    <input type="text" id="cart-promo-input" class="promo-input-box" placeholder="pakai kode promo" autocomplete="off">
                    <button type="button" onclick="applyPromoCode()" 
                            style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: #F1F5F9; border: none; padding: 0.45rem 0.85rem; border-radius: 10px; font-size: 0.75rem; font-weight: 800; cursor: pointer; color: #0F172A; transition: all 0.2s;"
                            onmouseover="this.style.background='#E2E8F0';"
                            onmouseout="this.style.background='#F1F5F9';">
                        Gunakan
                    </button>
                </div>
                <div id="promo-message" style="font-size: 0.78rem; font-weight: 600; margin-top: 0.45rem; display: none;"></div>
            </div>

            <div style="border-top: 1.5px solid #E2E8F0; padding-top: 1.25rem; margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: baseline;">
                <span style="font-size: 1.05rem; font-weight: 700; color: #000000;">Total</span>
                <span id="total-with-shipping" style="font-size: 1.35rem; font-weight: 900; color: #000000; letter-spacing: -0.5px;">Rp 0</span>
            </div>

            <button type="button" onclick="proceedCheckoutFromCartPage()" 
                    style="width: 100%; background: #000000; color: #FFFFFF; font-weight: 800; font-size: 1rem; padding: 0.95rem 1rem; border-radius: 50px; border: none; cursor: pointer; transition: all 0.2s; text-align: center; box-shadow: 0 4px 14px rgba(0,0,0,0.15);"
                    onmouseover="this.style.background='#1E293B'; this.style.transform='translateY(-1px)';"
                    onmouseout="this.style.background='#000000'; this.style.transform='translateY(0)';">
                checkout
            </button>
        </div>
    </div>

    <!-- Bottom Footnote -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 2.5rem; font-size: 0.8rem; color: #94A3B8; font-weight: 500; flex-wrap: wrap; gap: 0.5rem;">
        <span id="bottom-cart-stats">0 barang · 0 toko · Semua kuantitas 1</span>
        <span>Contoh tampilan checkout — bukan transaksi nyata</span>
    </div>

</div>

@push('scripts')
<script>
    let appliedDiscount = 0;
    let appliedVoucherCode = '';
    const SHIPPING_COST = 12000;

    function renderCartPage() {
        const cart = getCart();
        const container = document.getElementById('cart-page-items-container');
        const summaryText = document.getElementById('cart-summary-text');
        const subtotalLabel = document.getElementById('subtotal-label');
        const totalValue = document.getElementById('total-with-shipping');
        const shippingValue = document.getElementById('shipping-value');
        const bottomStats = document.getElementById('bottom-cart-stats');

        if (!container) return;

        if (cart.length === 0) {
            container.innerHTML = `
                <div style="text-align: center; padding: 4.5rem 2rem; color: #94A3B8;">
                    <i class="fa-solid fa-cart-shopping fa-3x" style="color: #CBD5E1; margin-bottom: 1rem; display: block;"></i>
                    <h3 style="font-weight: 800; color: #0F172A; font-size: 1.25rem; margin-bottom: 0.35rem;">Keranjang Anda Masih Kosong</h3>
                    <p style="font-size: 0.9rem; margin-bottom: 1.5rem;">Yuk temukan barang thrifting & preloved impian Anda!</p>
                    <a href="{{ route('products.index') }}" style="background: #000; color: #FFF; font-weight: 800; padding: 0.75rem 1.75rem; border-radius: 50px; text-decoration: none; font-size: 0.9rem; display: inline-block;">Mulai Belanja</a>
                </div>
            `;
            summaryText.innerText = '0 produk dari 0 toko';
            subtotalLabel.innerText = 'Subtotal (0 barang)';
            shippingValue.innerText = 'Rp 0';
            totalValue.innerText = 'Rp 0';
            if (bottomStats) bottomStats.innerText = '0 barang · 0 toko · Semua kuantitas 1';
            return;
        }

        // Group by store
        const grouped = {};
        let totalSelectedQty = 0;
        let totalSelectedPrice = 0;
        let storeCount = 0;

        cart.forEach(item => {
            const store = item.store_name || 'Ruang Lemari Store';
            if (!grouped[store]) {
                grouped[store] = [];
                storeCount++;
            }
            grouped[store].push(item);

            if (item.selected) {
                totalSelectedQty += item.qty;
                totalSelectedPrice += (item.price * item.qty);
            }
        });

        summaryText.innerText = `${cart.length} produk dari ${storeCount} toko`;
        subtotalLabel.innerText = `Subtotal (${totalSelectedQty} barang)`;

        const subtotalValueEl = document.getElementById('subtotal-value');
        if (subtotalValueEl) {
            subtotalValueEl.innerText = formatRupiah(totalSelectedPrice);
        }

        const effectiveDiscount = Math.min(appliedDiscount, totalSelectedPrice);
        const discountRowEl = document.getElementById('cart-discount-row');
        const discountLabelEl = document.getElementById('cart-discount-label');
        const discountValueEl = document.getElementById('cart-discount-value');
        if (discountRowEl && discountLabelEl && discountValueEl) {
            if (effectiveDiscount > 0 && appliedVoucherCode) {
                discountRowEl.style.display = 'flex';
                discountLabelEl.innerText = `Diskon Barang (${appliedVoucherCode})`;
                discountValueEl.innerText = '-' + formatRupiah(effectiveDiscount);
            } else {
                discountRowEl.style.display = 'none';
            }
        }

        const currentShipping = totalSelectedQty > 0 ? SHIPPING_COST : 0;
        shippingValue.innerText = formatRupiah(currentShipping);

        const discountedSubtotal = Math.max(0, totalSelectedPrice - effectiveDiscount);
        const finalTotal = discountedSubtotal + currentShipping;
        totalValue.innerText = formatRupiah(finalTotal);

        if (bottomStats) {
            bottomStats.innerText = `${totalSelectedQty} barang · ${storeCount} toko · Semua kuantitas ${totalSelectedQty > 0 ? 'aktif' : '0'}`;
        }

        let html = '';

        for (const [storeName, items] of Object.entries(grouped)) {
            html += `
                <div style="background: #E5E7EB; padding: 0.65rem 2.25rem; font-weight: 700; font-size: 0.9rem; color: #0F172A;">
                    ${storeName}
                </div>
            `;

            items.forEach((item, idx) => {
                const borderBottom = (idx === items.length - 1) ? '' : 'border-bottom: 1px solid #E2E8F0;';
                const imgTag = item.image 
                    ? `<img src="${item.image}" alt="${item.name}" style="width: 100%; height: 100%; object-fit: contain;">`
                    : `<i class="fa-solid fa-shirt" style="font-size: 1.5rem; color: #64748B;"></i>`;

                html += `
                    <div style="padding: 1.25rem 2.25rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; ${borderBottom}">
                        <div style="display: flex; align-items: center; gap: 1.25rem; flex: 1; min-width: 0;">
                            <!-- Checkbox -->
                            <input type="checkbox" class="rp-custom-check" ${item.selected ? 'checked' : ''} onchange="toggleCartPageItemSelection(${item.id})">

                            <!-- Thumbnail -->
                            <div style="width: 68px; height: 68px; border: 1.5px solid #E2E8F0; border-radius: 16px; background: #F8FAFC; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 4px; flex-shrink: 0;">
                                ${imgTag}
                            </div>

                            <!-- Info -->
                            <div style="min-width: 0;">
                                <div style="font-weight: 800; font-size: 0.95rem; color: #000000; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    ${item.name}
                                </div>
                                <div style="font-size: 0.78rem; color: #C2410C; font-weight: 600; margin-top: 0.2rem;">
                                    ${item.variant || item.size || 'Koze Classic / Silver black'}
                                </div>
                            </div>
                        </div>

                        <!-- Stepper & Price -->
                        <div style="display: flex; align-items: center; gap: 2.5rem;">
                            <!-- Stepper -->
                            <div style="display: inline-flex; align-items: center; border: 1.5px solid #CBD5E1; border-radius: 50px; padding: 2px 10px; gap: 12px; background: #FFFFFF;">
                                <button type="button" onclick="updateCartQty(${item.id}, -1); renderCartPage();" style="border: none; background: transparent; font-size: 1rem; font-weight: 700; color: #0F172A; cursor: pointer; padding: 2px 4px;">-</button>
                                <span style="font-weight: 700; font-size: 0.85rem; color: #0F172A; min-width: 14px; text-align: center;">${item.qty}</span>
                                <button type="button" onclick="updateCartQty(${item.id}, 1); renderCartPage();" style="border: none; background: transparent; font-size: 1rem; font-weight: 700; color: #0F172A; cursor: pointer; padding: 2px 4px;">+</button>
                            </div>

                            <!-- Price -->
                            <div style="font-weight: 800; font-size: 1.05rem; color: #000000; min-width: 125px; text-align: right; letter-spacing: -0.3px;">
                                ${formatRupiah(item.price * item.qty)}
                            </div>
                        </div>
                    </div>
                `;
            });
        }

        container.innerHTML = html;
    }

    function toggleCartPageItemSelection(id) {
        let cart = getCart();
        let item = cart.find(i => i.id === id);
        if (item) {
            item.selected = !item.selected;
            saveCart(cart);
            renderCartPage();
        }
    }

    function applyPromoCode() {
        const codeInput = document.getElementById('cart-promo-input');
        const code = codeInput ? codeInput.value.trim() : '';
        const msgEl = document.getElementById('promo-message');

        if (!code) {
            msgEl.style.display = 'block';
            msgEl.style.color = '#EF4444';
            msgEl.innerText = 'Masukkan kode promo terlebih dahulu.';
            return;
        }

        const cart = getCart();
        const selected = cart.filter(i => i.selected);
        const subtotal = selected.reduce((acc, i) => acc + (i.price * i.qty), 0);
        const sellerIds = selected.map(i => i.seller_id).filter(Boolean);
        const productIds = selected.map(i => i.id).filter(Boolean);

        fetch("{{ route('api.vouchers.check') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ code: code, subtotal: subtotal, seller_ids: sellerIds, product_ids: productIds })
        })
        .then(r => r.json())
        .then(res => {
            const data = res.data || res;
            if (data.success) {
                appliedDiscount = data.discount_amount || 0;
                appliedVoucherCode = data.code;
                msgEl.style.display = 'block';
                msgEl.style.color = '#10B981';
                msgEl.innerText = data.message || 'Kode promo berhasil digunakan!';
                renderCartPage();
            } else {
                appliedDiscount = 0;
                appliedVoucherCode = '';
                msgEl.style.display = 'block';
                msgEl.style.color = '#EF4444';
                msgEl.innerText = data.message || 'Kode promo tidak valid.';
                renderCartPage();
            }
        }).catch(() => {
            msgEl.style.display = 'block';
            msgEl.style.color = '#EF4444';
            msgEl.innerText = 'Terjadi kesalahan saat memverifikasi kode promo.';
        });
    }

    function proceedCheckoutFromCartPage() {
        const cart = getCart();
        const selectedItems = cart.filter(i => i.selected);

        if (selectedItems.length === 0) {
            alert('Silakan centang minimal 1 barang di keranjang untuk checkout.');
            return;
        }

        const itemsPayload = selectedItems.map(i => ({ id: i.id, qty: i.qty }));
        let url = `{{ route('orders.checkout') }}?items=` + encodeURIComponent(JSON.stringify(itemsPayload));
        if (appliedVoucherCode) {
            url += `&voucher_code=` + encodeURIComponent(appliedVoucherCode);
        }
        window.location.href = url;
    }

    document.addEventListener('DOMContentLoaded', function() {
        renderCartPage();
    });
</script>
@endpush
@endsection
