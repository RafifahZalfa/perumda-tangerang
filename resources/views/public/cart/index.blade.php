@extends('layouts.layout')

@include('partials.accessibility')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="container py-4 pt-5 pt-md-4 mt-8 px-3 px-sm-4">
    {{-- Header Keranjang + Tombol Tambah --}}
    <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-center mb-3 gap-2">
        <h4 class="text-center text-sm-start mb-0 fw-bold text-dark">🛒 Keranjang Belanja</h4>
        <a href="{{ route('public.products.index') }}" class="btn btn-sm btn-primary">+ Tambah Produk</a>
    </div>

    @php $cart = session()->get('cart', []); @endphp

    @if(!empty($cart) && count($cart) > 0)
    <form action="{{ route('public.cart.bulkAction') }}" method="POST">
        @csrf

        <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="select-all">
            <label class="form-check-label fw-semibold" for="select-all">Pilih Semua</label>
        </div>

        <div class="row">
            @foreach($cart as $id => $item)
                @if(isset($item['name']) && isset($item['stock']))
                <div class="col-12 col-sm-12 col-md-6 mb-3">
                    <div class="card bg-light border-0 shadow-sm rounded-3 p-2">
                        <div class="d-flex align-items-start">
                            <input 
                                type="checkbox" 
                                class="form-check-input mt-2 me-2 item-checkbox" 
                                name="selected[]" 
                                value="{{ $id }}" 
                                data-price="{{ $item['price'] }}" 
                                data-quantity="{{ $item['quantity'] }}"
                                {{ ($item['stock'] ?? 0) <= 0 ? 'disabled' : '' }}
                            >

                            <img src="{{ asset('storage/' . ltrim($item['image'], '\\/')) }}"
                                alt="{{ $item['name'] }}"
                                class="img-thumbnail me-3"
                                style="width: 80px; height: 80px; object-fit: cover; border-radius: 0.75rem;">

                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1">{{ $item['name'] }}</h6>
                                <p class="mb-1 text-muted">Rp {{ number_format($item['price'], 0, ',', '.') }}/kg</p>
                                <p class="mb-1 small {{ ($item['stock'] ?? 0) <= 0 ? 'text-danger' : '' }}">
                                    {{ ($item['stock'] ?? 0) <= 0 ? '❌ Produk habis' : 'Stok: ' . $item['stock'] }}
                                </p>

                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div class="d-flex align-items-center">
                                        <button type="button" class="btn btn-sm btn-outline-secondary btn-update-qty"
                                            data-id="{{ $id }}"
                                            data-action="decrement"
                                            {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>
                                            -
                                        </button>

                                        <span class="mx-2">{{ $item['quantity'] }}</span>

                                        <button type="button" class="btn btn-sm btn-outline-secondary btn-update-qty"
                                            data-id="{{ $id }}"
                                            data-action="increment">
                                            +
                                        </button>
                                    </div>

                                    <button type="button" class="btn btn-sm btn-danger btn-remove-item" data-id="{{ $id }}">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            @endforeach
        </div>

        <div class="mt-3 text-center">
            <h5 class="fw-bold">Total: Rp <span id="total-price">0</span></h5>
        </div>

        <div class="d-flex justify-content-center mt-3">
            <button type="submit" class="btn btn-success px-4 py-2" id="checkout-btn" disabled>🧾 Proses Pembelian</button>
        </div>
    </form>
    @else
    <p class="text-center">Keranjang Anda kosong.</p>
    <div class="text-center mt-3">
        <a href="{{ route('public.products.index') }}" class="btn btn-primary btn-sm">+ Mulai Belanja</a>
    </div>
    @endif
</div>

<style>
@media (max-width: 576px) {
    .card .btn {
        font-size: 0.875rem;
        padding: 0.4rem 0.6rem;
    }

    .card h6 {
        font-size: 1rem;
    }

    .card p {
        font-size: 0.85rem;
    }

    .img-thumbnail {
        width: 64px !important;
        height: 64px !important;
    }

    .d-flex.justify-content-between {
        flex-direction: column !important;
        align-items: flex-start;
        gap: 0.5rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('.item-checkbox');
    const checkoutBtn = document.getElementById('checkout-btn');
    const selectAll = document.getElementById('select-all');
    const totalPriceEl = document.getElementById('total-price');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function updateButtonStateAndTotal() {
        let selected = 0;
        let total = 0;

        checkboxes.forEach(cb => {
            if (cb.checked && !cb.disabled) {
                const price = parseInt(cb.dataset.price || 0);
                const qty = parseInt(cb.dataset.quantity || 0);
                total += price * qty;
                selected++;
            }
        });

        totalPriceEl.textContent = total.toLocaleString('id-ID');
        checkoutBtn.disabled = selected === 0;
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            updateButtonStateAndTotal();
            const enabled = [...checkboxes].filter(c => !c.disabled);
            selectAll.checked = enabled.length > 0 && enabled.every(c => c.checked);
        });
    });

    selectAll.addEventListener('change', function () {
        checkboxes.forEach(cb => {
            if (!cb.disabled) cb.checked = selectAll.checked;
        });
        updateButtonStateAndTotal();
    });

    updateButtonStateAndTotal();

    document.querySelectorAll('.btn-update-qty').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            const action = this.dataset.action;
            const qtySpan = this.parentElement.querySelector('span');
            const cb = document.querySelector(`.item-checkbox[value="${id}"]`);

            fetch(`/cart/update/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'X-HTTP-Method-Override': 'PUT'
                },
                body: JSON.stringify({ action: action })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && typeof data.new_quantity !== 'undefined') {
                    qtySpan.textContent = data.new_quantity;
                    cb.dataset.quantity = data.new_quantity;

                    const decrementBtn = btn.parentElement.querySelector('[data-action="decrement"]');
                    if (decrementBtn) {
                        decrementBtn.disabled = data.new_quantity <= 1;
                    }

                    updateButtonStateAndTotal();
                }
            })
            .catch(() => alert("Gagal update kuantitas."));
        });
    });

    document.querySelectorAll('.btn-remove-item').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!confirm('Yakin ingin menghapus item ini?')) return;

            const id = this.dataset.id;

            fetch(`/cart/remove/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-HTTP-Method-Override': 'DELETE'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const card = this.closest('.col-12');
                    if (card) card.remove();

                    updateButtonStateAndTotal();
                }
            })
            .catch(() => alert("Gagal menghapus item."));
        });
    });
});
</script>
@endsection
