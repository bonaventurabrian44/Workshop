<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cart Furniture</title>

    <!-- utilities & main CSS -->
    <link rel="stylesheet" href="{{ asset('css/utilities.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex: 1;
            /* menjaga footer di bawah */
            padding-top: 100px;
        }
    </style>
        <style>
        .container {
            width: 90%;
        }

        .body {
            padding-bottom: 90px;
        }

        h2 {
            font-family: "NotoIKEA", "Verdana", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 3rem;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 130px 1fr 200px 150px;
            align-items: center;
            gap: 20px;
            padding: 25px 0;
            border-top: 1px solid #000000ff;
            /* ← garis atas */
            border-bottom: 1px solid #000000ff;
            /* ← garis bawah */
        }

        .cart-item img {
            width: 120px;
            border-radius: 4px;
        }

        .info small {
            background: #ffdd00;
            padding: 4px 7px;
            border-radius: 4px;
            font-weight: bold;
        }

        .item-price {
            background: #ffdd00;
            padding: 5px 12px;
            display: inline-block;
            margin-top: 8px;
            border-radius: 4px;
            font-weight: bold;
        }

        .qty-control {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .qty-control button {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            border: 1px solid #ccc;
            background: white;
            cursor: pointer;
            font-size: 18px;
        }

        .subtotal {
            font-weight: bold;
            font-size: 20px;
        }

        .icons {
            display: flex;
            gap: 15px;
            font-size: 22px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .cart-item {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .qty-control {
                justify-content: center;
            }
        }

        .cart-header {
            display: grid;
            text-align: center;
            grid-template-columns: 130px 1fr 200px 150px;
            gap: 20px;
        }


        /* ITEM LAYOUT */
        .cart-item {
            display: grid;
            grid-template-columns: 130px 1fr 200px 150px;
            align-items: center;
            gap: 20px;
            padding: 25px 0;
            border-top: 1px solid #000;
        }

        .cart-item img {
            width: 120px;
            border-radius: 4px;
        }

        /* QTY MIRIP IKEA */
        .qty-control {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            border: 2px solid #ddd;
            padding: 10px 25px;
            border-radius: 40px;
            width: fit-content;
            margin: auto;
        }

        .qty-control button {
            background: none;
            border: none;
            font-size: 22px;
            cursor: pointer;
        }

        /* BAGIAN SUBTOTAL + ICON */
        .subtotal-area {
            text-align: center;

        }

        .subtotal-area .subtotal {
            font-size: 1.4rem;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .delete-button {
            position: relative;
            border-radius: 6px;
            width: 115px;
            /* Lebar diperkecil */
            height: 36px;
            cursor: pointer;
            display: flex;
            align-items: center;
            border: 1px solid #cc0000;
            background-color: #e50000;
            overflow: hidden;
            transition: all 0.3s;
            transform: translateX(15px);

        }

        /* animasi umum */
        .delete-button .button__text,
        .delete-button .button__icon {
            transition: all 0.3s;
        }

        /* posisi teks */
        .delete-button .button__text {
            transform: translateX(25px);
            /* disesuaikan dari 35px */
            color: #fff;
            font-weight: 600;
            font-size: 14px;
        }

        /* ikon */
        .delete-button .button__icon {
            position: absolute;
            transform: translateX(82px);
            /* dari 109px jadi lebih kecil */
            height: 100%;
            width: 33px;
            /* dari 39px */
            background-color: #cc0000;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ukuran ikon SVG */
        .delete-button .svg {
            width: 18px;
            /* lebih kecil agar proporsional */
        }

        /* hover */
        .delete-button:hover {
            background: #cc0000;
        }

        .delete-button:hover .button__text {
            color: transparent;
        }

        .delete-button:hover .button__icon {
            width: 113px;
            /* disesuaikan dari 148px */
            transform: translateX(0);
        }

        /* active */
        .delete-button:active .button__icon {
            background-color: #b20000;
        }

        .delete-button:active {
            border: 1px solid #b20000;
        }

        .checkout-btn {
            margin-top: 20px;
            margin-bottom: 20px;
            width: 100%;
            background: #000;
            color: #fff;
            padding: 15px;
            font-size: 16px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
        }

        .checkout-btn:hover {
            background: #333;
        }

    



        /* ============================
   SUPER SMALL DEVICES (≤ 360px)
   ============================ */
        @media (max-width: 475px) {
            .container {
                width: 95%;
            }

            h2 {
                font-size: 2rem !important;
                margin: 2rem auto;
            }

            .cart-header {
                display: none;
            }

            .cart-item {
                grid-template-columns: 100px 1fr;
                /* FOTO | INFO */
                text-align: left;
                padding: 15px 0;
                gap: 10px;
            }

            .cart-item img {
                width: 85px;
            }

            .info h3 {
                font-size: 15px;
                margin-bottom: 5px;
            }

            .info p {
                font-size: 12px;
                line-height: 14px;
            }

            .item-price {
                font-size: 13px;
                padding: 4px 7px;
            }

            .qty-control {
                order: 2;
                /* pindah tepat setelah subtotal */
                justify-content: flex-start;
                margin-left: 16px;

                /* ukuran kecil */
                gap: 6px;
                padding: 4px 10px;
                border-radius: 20px;
                transform: scale(0.85);
                transform-origin: left;
            }

            .qty-control button {
                font-size: 16px;
                /* angka tombol diperkecil */
            }

            .qty-control span {
                font-size: 15px;
                /* angka qty diperkecil */
            }
        }

        /* Subtotal */
        .subtotal-area .subtotal {
            font-size: 1.2rem;
            margin: 0;
        }

        .delete-button {
            transform: translateX(0);
        }

        /* Delete button */
        .delete-button {
            width: 90px;
            height: 32px;
            margin: 0 auto;
            /* pusat otomatis */
            transform: translateX(0);
            /* hilangkan geser */
        }

        .delete-button .button__text {
            font-size: 12px;
            transform: translateX(17px);
        }

        .delete-button .button__icon {
            width: 26px;
            transform: translateX(60px);
        }

        .delete-button:hover .button__icon {
            width: 90px;
        }

        /* ============================
   EXTRA SMALL (≤ 300px)
   ============================ */
        @media (max-width: 300px) {

            h2 {
                font-size: 1.4rem !important;
            }

            .cart-item img {
                width: 70px;
            }

            .qty-control {
                padding: 4px 10px;
                gap: 8px;
            }

            .delete-button {
                width: 80px;
                height: 28px;
            }

            .delete-button .button__text {
                font-size: 11px;
                transform: translateX(15px);
            }

            .delete-button .button__icon {
                width: 22px;
                transform: translateX(52px);
            }
        }
    </style>
</head>

<body>

    @include('partials.navbar')


        <main>

            <div class="container">
                <h2>Keranjang Belanja Anda</h2>
                <div class="cart-header">
                    <div></div> <!-- kolom gambar (kosong) -->
                    <div></div> <!-- kolom nama (kosong) -->
                    <div>Jumlah</div> <!-- kolom QTY -->
                    <div>Subtotal</div> <!-- kolom subtotal -->
                </div>


                @if ($cart && $cart->items->count() > 0)
                    @foreach ($cart->items as $item)
                        @php
                            $product = $item->product;
                            $subtotal = $item->price * $item->quantity;
                        @endphp

                        <div class="cart-item" data-price="{{ $item->price }}">

                            <!-- GAMBAR PRODUK -->
                            <img src="{{ asset($product->gambar) }}" alt="{{ $product->nama_produk }}">

                            <!-- INFO PRODUK -->
                            <div class="info">
                                <h3>{{ $product->nama_produk }}</h3>
                                <p>{{ $product->jenis_kayu}}</p>
                                <div class="item-price">
                                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                                </div>
                            </div>

                            <!-- QTY CONTROL -->
                            <div class="qty-control">
                                <button class="btn-minus">−</button>
                                <span class="qty">{{ $item->quantity }}</span>
                                <button class="btn-plus">+</button>
                            </div>

                            <!-- SUBTOTAL & DELETE -->
                            <div class="subtotal-area">
                                <div class="subtotal">
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </div>

                                <button class="delete-button btn-delete" data-id="{{ $item->id }}">
                                    <span class="button__text">Delete</span>
                                    <span class="button__icon">
                                        <svg class="svg" height="512" viewBox="0 0 512 512" width="512"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M112,112l20,320c.95,18.49,14.4,32,32,32H348c17.67,0,30.87-13.51,32-32l20-320"
                                                style="fill:none;stroke:#fff;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px"/>
                                            <line style="stroke:#fff;stroke-linecap:round;stroke-miterlimit:10;stroke-width:32px"
                                                x1="80" x2="432" y1="112" y2="112"/>
                                            <path d="M192,112V72h0a23.93,23.93,0,0,1,24-24h80a23.93,23.93,0,0,1,24,24h0v40"
                                                style="fill:none;stroke:#fff;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>

                        </div>
                    @endforeach
                @else
                    <p style="text-align:center; margin-top:30px; font-size:18px;">
                        Keranjang anda masih kosong.
                    </p>
                @endif

                <div style="margin-top:20px; font-size:18px; font-weight:bold;">
                    Total: <span id="floatingTotal">Rp 0</span>
                </div>

        <button class="checkout-btn" onclick="window.location.href='{{ route('checkout.page') }}'">
            Checkout
        </button>



            </div>

            </div>
            </div>

        </main>
        <script>

            // format angka → Rupiah
            function formatRupiah(num) {
                return "Rp " + num.toLocaleString("id-ID");
            }

            // hitung ulang subtotal global
            function updateTotal() {
                let total = 0;
                document.querySelectorAll(".cart-item").forEach(item => {
                    let price = parseInt(item.dataset.price);
                    let qty = parseInt(item.querySelector(".qty").innerText);
                    total += price * qty;
                });
                document.getElementById("floatingTotal").innerText = formatRupiah(total);
            }

            // + qty
            document.addEventListener("click", e => {
                if (e.target.classList.contains("btn-plus")) {
                    let item = e.target.closest(".cart-item");
                    let qty = item.querySelector(".qty");
                    qty.innerText = parseInt(qty.innerText) + 1;

                    // update subtotal item
                    let price = parseInt(item.dataset.price);
                    item.querySelector(".subtotal").innerText = formatRupiah(price * qty.innerText);

                    updateTotal();
                }
            });

            // - qty
            document.addEventListener("click", e => {
            if (e.target.classList.contains("btn-plus") || e.target.classList.contains("btn-minus")) {

                let item = e.target.closest(".cart-item");
                let qtySpan = item.querySelector(".qty");
                let currentQty = parseInt(qtySpan.innerText);
                let itemId = item.querySelector(".delete-button").dataset.id; // ID cart item

                let price = parseInt(item.dataset.price);

                // update qty UI
                if (e.target.classList.contains("btn-plus")) {
                    currentQty++;
                } else if (e.target.classList.contains("btn-minus") && currentQty > 1) {
                    currentQty--;
                }

                qtySpan.innerText = currentQty;
                item.querySelector(".subtotal").innerText = formatRupiah(price * currentQty);
                updateTotal();

                // ====== KIRIM PERUBAHAN KE SERVER ======
                fetch("{{ route('cart.update') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        item_id: itemId,
                        quantity: currentQty
                    })
                })
                .then(res => res.json())
                .then(res => {
                    if (!res.success) {
                        alert("Gagal update jumlah item");
                    }
                })
                .catch(err => {
                    console.error(err);
                });
            }
        });


            // saat halaman pertama kali dibuka
            updateTotal();

        </script>
        <script>
            document.addEventListener("click", function (e) {

                const btn = e.target.closest(".btn-delete");
                if (!btn) return;

                let itemId = btn.dataset.id;
                let item = btn.closest(".cart-item");

                Swal.fire({
                    title: "Hapus Item?",
                    text: "Item ini akan dihapus dari keranjang.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Ya, hapus",
                    cancelButtonText: "Batal",
                }).then(result => {

                    if (!result.isConfirmed) return;

                    fetch(`/cart/item/${itemId}`, {
                        method: "DELETE",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                            "Accept": "application/json"
                        }
                    })
                    .then(res => res.json())
                    .then(res => {
                        console.log("Delete response:", res); // DEBUG

                        if (res.success) {
                            item.remove();
                            updateTotal();

                            Swal.fire({
                                title: "Terhapus!",
                                text: "Item berhasil dihapus.",
                                icon: "success",
                                timer: 1500,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire("Gagal", "Item gagal dihapus", "error");
                        }
                    })
                    .catch(err => {
                        console.error("Delete error:", err);
                        Swal.fire("Error", "Terjadi kesalahan server", "error");
                    });

                });
            });

        </script>

   


    @include('partials.footer')
    </body>

</html>