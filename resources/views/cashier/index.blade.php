@extends('layouts.app')

@section('title', 'Modul Kasir')

@section('content')
<form method="POST" action="{{ route('cashier.store') }}" id="cashierForm">
    @csrf
    <div class="row g-4">
        <div class="col-xl-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <input id="productSearch" class="form-control mb-3" placeholder="Cari produk">
                    <div class="row g-3" id="productGrid">
                        @foreach($products as $product)
                            <div class="col-md-6 product-card" data-name="{{ strtolower($product->name) }}">
                                <button type="button" class="card h-100 w-100 text-start border product-button"
                                    data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock }}">
                                    <div class="card-body">
                                        <div class="d-flex gap-3">
                                            <img class="product-thumb" src="{{ $product->imageUrl() ?: 'https://placehold.co/80x80?text=Produk' }}" alt="{{ $product->name }}">
                                            <div>
                                                <strong>{{ $product->name }}</strong>
                                                <div class="small text-muted">{{ $product->category->name }} · Stok {{ $product->stock }}</div>
                                                <div>Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5>Keranjang</h5>
                    <div class="table-responsive">
                        <table class="table align-middle" id="cartTable">
                            <thead><tr><th>Produk</th><th style="width:110px">Qty</th><th>Subtotal</th><th></th></tr></thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <div id="cartInputs"></div>
                    <div class="d-flex justify-content-between fs-5 fw-bold border-top pt-3">
                        <span>Total</span><span id="totalText">Rp 0</span>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Jumlah Pembayaran</label>
                        <input type="number" min="0" name="paid_amount" id="paidAmount" class="form-control" required>
                    </div>
                    <div class="d-flex justify-content-between mt-3">
                        <span>Kembalian</span><strong id="changeText">Rp 0</strong>
                    </div>
                    <button class="btn btn-primary w-100 mt-4">Simpan Transaksi</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const cart = new Map();
    const rupiah = (value) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value);

    function renderCart() {
        const tbody = document.querySelector('#cartTable tbody');
        const inputs = document.getElementById('cartInputs');
        tbody.innerHTML = '';
        inputs.innerHTML = '';
        let total = 0;
        let index = 0;

        cart.forEach((item, id) => {
            const subtotal = item.price * item.quantity;
            total += subtotal;
            tbody.insertAdjacentHTML('beforeend', `
                <tr>
                    <td>${item.name}<div class="small text-muted">${rupiah(item.price)}</div></td>
                    <td><input type="number" min="1" max="${item.stock}" value="${item.quantity}" class="form-control form-control-sm qty-input" data-id="${id}"></td>
                    <td>${rupiah(subtotal)}</td>
                    <td><button type="button" class="btn btn-sm btn-outline-danger remove-item" data-id="${id}">×</button></td>
                </tr>
            `);
            inputs.insertAdjacentHTML('beforeend', `
                <input type="hidden" name="items[${index}][product_id]" value="${id}">
                <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
            `);
            index++;
        });

        document.getElementById('totalText').textContent = rupiah(total);
        const paid = Number(document.getElementById('paidAmount').value || 0);
        document.getElementById('changeText').textContent = rupiah(Math.max(0, paid - total));
    }

    document.querySelectorAll('.product-button').forEach((button) => {
        button.addEventListener('click', () => {
            const id = button.dataset.id;
            const existing = cart.get(id);
            if (existing) existing.quantity = Math.min(existing.stock, existing.quantity + 1);
            else cart.set(id, { name: button.dataset.name, price: Number(button.dataset.price), stock: Number(button.dataset.stock), quantity: 1 });
            renderCart();
        });
    });

    document.addEventListener('input', (event) => {
        if (event.target.classList.contains('qty-input')) {
            const item = cart.get(event.target.dataset.id);
            item.quantity = Math.max(1, Math.min(item.stock, Number(event.target.value)));
            renderCart();
        }
        if (event.target.id === 'paidAmount') renderCart();
        if (event.target.id === 'productSearch') {
            const keyword = event.target.value.toLowerCase();
            document.querySelectorAll('.product-card').forEach((card) => card.classList.toggle('d-none', !card.dataset.name.includes(keyword)));
        }
    });

    document.addEventListener('click', (event) => {
        if (event.target.classList.contains('remove-item')) {
            cart.delete(event.target.dataset.id);
            renderCart();
        }
    });
</script>
@endpush
