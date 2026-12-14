@extends('layout.main')
@section('page_title', 'Shopping / Order')
@section('page_subtitle', 'Pilih produk untuk ditambahkan ke pesanan')
@section('content')
<style>
    .shop-wrap{ display:flex; gap:20px; align-items:flex-start; }
    .shop-catalog{ flex:1; min-width:0; }
    .shop-cart{ width:360px; flex-shrink:0; position:sticky; top:92px; }
    @media (max-width:992px){ .shop-wrap{ flex-direction:column; } .shop-cart{ width:100%; position:static; } }

    .shop-grid{ display:grid; grid-template-columns:repeat(3,1fr); gap:16px; }
    @media (max-width:1300px){ .shop-grid{ grid-template-columns:repeat(2,1fr); } }
    @media (max-width:560px){ .shop-grid{ grid-template-columns:1fr; } }

    .sp-card{ background:#fff; border:1px solid var(--nx-line); border-radius:16px; padding:14px; box-shadow:0 1px 3px rgba(16,24,40,.04); }
    .sp-thumb{ height:84px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:30px; margin-bottom:12px; color:#94a3b8; }
    .sp-name{ font-size:14px; font-weight:700; color:#0f172a; }
    .sp-price{ color:var(--nx-accent); font-weight:800; font-size:15px; margin-top:3px; }
    .sp-card .add-to-cart{ width:100%; margin-top:11px; border-radius:10px; }

    /* Panel keranjang */
    .sc-panel{ background:#fff; border:1px solid var(--nx-line); border-radius:18px; box-shadow:0 1px 3px rgba(16,24,40,.04); overflow:hidden; }
    .sc-head{ padding:18px 20px 14px; border-bottom:1px solid var(--nx-line); }
    .sc-head h3{ font-size:16px; font-weight:800; margin:0 0 12px; }
    .sc-body{ padding:8px 20px; max-height:360px; overflow:auto; }
    .shop-cart table{ width:100%; margin:0; }
    .shop-cart table thead th{ font-size:11px; text-transform:uppercase; color:var(--nx-muted); border:none; padding:8px 6px; letter-spacing:.03em; }
    .shop-cart table td{ padding:8px 6px; border-top:1px solid var(--nx-line); vertical-align:middle; font-size:13.5px; }
    .shop-cart .quantity-input{ width:62px; height:34px; padding:4px 8px; display:inline-block; }
    .shop-cart .remove-from-cart{ border-radius:9px; padding:4px 10px; font-size:12px; }
    .sc-sum{ padding:16px 20px; background:#fbfbfe; border-top:1px solid var(--nx-line); display:flex; align-items:center; justify-content:space-between; }
    .sc-sum .lbl{ font-size:14px; color:var(--nx-muted); }
    .sc-sum .tot{ font-size:24px; font-weight:800; color:#0f172a; }
    .sc-pay{ display:flex; gap:10px; padding:16px 20px; }
    .sc-pay .btn{ flex:1; padding:12px 0; border-radius:12px; font-weight:700; }
    .sc-empty{ grid-column:1/-1; text-align:center; color:var(--nx-muted); padding:40px 0; }

    .shop-search{ position:relative; margin-bottom:16px; }
    .shop-search i{ position:absolute; left:16px; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:14px; pointer-events:none; }
    .shop-search input{ width:100%; border:1px solid var(--nx-line); border-radius:12px; padding:12px 14px 12px 42px; font-size:14px; background:#fff; color:#1f2430; }
    .shop-search input:focus{ outline:none; border-color:var(--nx-accent); box-shadow:0 0 0 3px rgba(99,102,241,.15); }
    .sp-card[hidden]{ display:none; }
    .shop-noresult{ grid-column:1/-1; text-align:center; color:var(--nx-muted); padding:40px 0; display:none; }
</style>

<div class="shop-wrap">
    <!-- Katalog produk -->
    <div class="shop-catalog">
        <div class="shop-search">
            <i class="fas fa-search"></i>
            <input type="text" id="shop-search-input" placeholder="Cari produk…" autocomplete="off">
        </div>
        <div class="shop-grid">
            @php $thumbs = ['#eef0ff','#dcfce7','#fef3c7','#fce7f3','#e0f2fe','#ffedd5','#ede9fe','#fee2e2']; @endphp
            @forelse($products as $i => $product)
                <div class="sp-card" data-search="{{ strtolower($product['nama_produk']) }}">
                    <div class="sp-thumb" style="background:{{ $thumbs[$i % count($thumbs)] }}">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="sp-name">{{ $product['nama_produk'] }}</div>
                    <div class="sp-price">Rp {{ number_format($product['harga'], 0, ',', '.') }}</div>
                    <button class="btn btn-success add-to-cart"
                            data-name="{{ $product['nama_produk'] }}"
                            data-price="{{ $product['harga'] }}">
                        <i class="fas fa-plus mr-1"></i> Tambah
                    </button>
                </div>
            @empty
                <div class="sc-empty">Belum ada produk.</div>
            @endforelse
            <div class="shop-noresult" id="shop-noresult">Produk tidak ditemukan.</div>
        </div>
    </div>

    <!-- Panel pesanan / keranjang -->
    <div class="shop-cart">
        <div class="sc-panel">
            <div class="sc-head">
                <h3>Pesanan</h3>
                <div class="form-group" style="margin:0;">
                    <label for="id_table" style="margin-bottom:6px;">Pilih Meja</label>
                    <select class="form-control select2" id="id_table" name="id_table" onchange="myFunction()" style="width:100%;">
                        <option value="0">Walk-in (tanpa meja)</option>
                        @foreach($rental as $m)
                            <option value="{{ $m->id_player }}">Meja {{ $m->no_meja }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="sc-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Harga</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="cart-items">
                        <!-- item keranjang di-inject oleh JavaScript -->
                    </tbody>
                </table>
            </div>

            <div class="sc-sum">
                <span class="lbl">Total</span>
                <span class="tot">Rp <span id="total-price">0</span></span>
            </div>

            <div class="sc-pay">
                <button class="btn btn-default" id="cancel-button">Batal</button>
                <button class="btn btn-secondary" id="save-button" style="display:none;">Simpan</button>
                <button class="btn btn-success" id="submit-button">Bayar</button>
            </div>
        </div>
    </div>
</div>

<script>
    const idTable = document.getElementById('id_table').value;
    console.log(idTable);

    function myFunction() {
        const saveButton = document.getElementById('save-button');
        const select = document.getElementById("id_table");

        // Tampilkan tombol "Simpan" jika yang dipilih adalah sebuah meja nyata.
        // Opsi pertama (indeks 0) adalah placeholder walk-in "0"; opsi meja
        // selalu setelahnya, berapa pun nilai id_player-nya (angka maupun
        // id member seperti "M123").
        if (select.selectedIndex > 0) {
            saveButton.style.display = 'inline-block';
        } else {
            saveButton.style.display = 'none';
        }
    }
    document.addEventListener('DOMContentLoaded', function () {
        const cartItems = [];
        const cartItemsContainer = document.getElementById('cart-items');
        const totalPriceElement = document.getElementById('total-price');

        function updateCart() {
            return new Promise((resolve) => {
        // Existing updateCart logic
        cartItemsContainer.innerHTML = '';
        let totalPrice = 0;
        cartItems.forEach((item, index) => {
            totalPrice += item.price * item.quantity;
            const row = document.createElement('tr');
            row.innerHTML = `
            <td>${item.name}</td>
            <td>
                <input type="number" class="form-control quantity-input" value="${item.quantity}" data-name="${item.name}">
            </td>
            <td>${item.price}</td>
            <td>
                <button class="btn btn-danger remove-from-cart" data-index="${index}">Remove</button>
            </td>
        `;
            cartItemsContainer.appendChild(row);
        });
        totalPriceElement.textContent = totalPrice;

        // Resolve the promise when done
        resolve();
    });
        }

        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function () {
                const name = this.getAttribute('data-name');
                const price = parseFloat(this.getAttribute('data-price'));
                const existingItem = cartItems.find(item => item.name === name);
                if (existingItem) {
                    existingItem.quantity++;
                } else {
                    cartItems.push({
                        name,
                        price,
                        quantity: 1
                    });
                }
                updateCart();
            });
        });

        document.getElementById('cancel-button').addEventListener('click', function () {
            cartItems.length = 0;
            updateCart();
        });

        // Event listener for the submit-button to handle order submission and redirect
        document.getElementById('submit-button').addEventListener('click',async function () {
            showLoading();

            const idTable = document.getElementById('id_table').value;
            fetch('{{ route("orders.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        id_table: idTable,
                        items: cartItems
                    })
                })
                .then(response => response.json()) // Tambahkan ini untuk memproses body respons ke JSON
                .then((data) => {
                    hideLoading();
                    console.log("Response received:", data);

                    if (data.success) {
                        showAlert('Order submitted successfully', 'success');
                        cartItems.length = 0;
                        updateCart();
                        console.log("order_id", data.order_id);

                        const printUrl = `{{ route('print.strukorder', ['order_id' => ':order_id', 'invoice_id' => ':invoice_id']) }}`
                            .replace(':order_id', data.order_id)
                            .replace(':invoice_id', data.invoice_id);

                        if (data.order_id && data.invoice_id) {
                            window.location.href = printUrl;
                        } else {
                            alert('Order ID atau Invoice ID tidak valid.');
                        }
                    } else {
                        alert('There was an error submitting the order');
                    }
                })
                .catch(error => {
                    hideLoading();
                    console.error('Error:', error);
                    alert('There was an error submitting the order. Please check the console for more details.');
                });

        });

        document.getElementById('save-button').addEventListener('click', function() {

            showLoading();

            const idTable = document.getElementById('id_table').value;
            fetch('{{ route("orders.store3") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ id_table: idTable, items: cartItems })
            })
            .then(response => response.json())
            .then(data => {
                // Hide the spinner
                hideLoading();

                if (data.success) {
                    showAlert('Success', 'Order submitted successfully', 'success')
                    cartItems.length = 0;
                    updateCart();
                } else {
                    alert('There was an error saving the order');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                // Hide the spinner in case of an error
                hideLoading();
                alert('There was an error saving the order. Please check the console for more details.');
            });
        });


        cartItemsContainer.addEventListener('click', function (event) {
            if (event.target.classList.contains('remove-from-cart')) {
                const index = parseInt(event.target.getAttribute('data-index'));
                cartItems.splice(index, 1);
                updateCart();
            }
        });

        cartItemsContainer.addEventListener('change', function (event) {
            if (event.target.classList.contains('quantity-input')) {
                const name = event.target.getAttribute('data-name');
                const quantity = parseInt(event.target.value);
                const item = cartItems.find(item => item.name === name);
                if (item) {
                    item.quantity = quantity;
                }
                updateCart();
            }
        });

        // --- Cari produk (filter katalog) ---
        const searchInput = document.getElementById('shop-search-input');
        if (searchInput) {
            const cards = document.querySelectorAll('.sp-card');
            const noResult = document.getElementById('shop-noresult');
            searchInput.addEventListener('input', function () {
                const q = this.value.trim().toLowerCase();
                let visible = 0;
                cards.forEach(card => {
                    const match = card.getAttribute('data-search').indexOf(q) !== -1;
                    card.hidden = !match;
                    if (match) visible++;
                });
                if (noResult) noResult.style.display = (visible === 0) ? 'block' : 'none';
            });
        }
    });
</script>
@endsection
