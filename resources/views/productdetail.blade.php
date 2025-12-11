<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $produk->nama_produk }} | FurnitureApik</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

body {
    min-height: 100vh;
}


        .product-container {
            margin-top: 2rem;
        }

        #footer {
            margin-top: auto;
        }

        .thumbnail-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            position: relative;
            margin-top: 10px;
        }

        .thumbnail-container {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            scroll-behavior: smooth;
            padding: 10px 0;
            max-width: 400px; /* sesuaikan */
        }

        .thumbnail-container::-webkit-scrollbar {
            display: none;
        }

        .thumb {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .thumb-btn {
            background: #ffffff;
            border: none;
            font-size: 22px;
            cursor: pointer;
            padding: 12px 18px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
            transition: 0.2s ease-in-out;
            margin: 0 18px;
        }

        .thumb-btn:hover {
            background: #f0f0f0;
        }

        .quantity-wrapper {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 15px;
        }

        /* Tombol keranjang */
        .btn-cart {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #FFD43B;
            border: none;
            padding: 12px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
            color: #000;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            transition: 0.2s ease;
        }

        .btn-cart:hover {
            background: #FFCA2C;
        }

        /* icon keranjang */
        .cart-icon {
            width: 22px;
            height: 22px;
        }

        /* Tombol panah gambar utama */
        .main-image-wrapper {
            position: relative;
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .img-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255,255,255,0.8);
            border: none;
            padding: 10px 14px;
            cursor: pointer;
            border-radius: 6px;
            font-size: 24px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            transition: 0.2s;
            user-select: none;
        }

        .img-nav-btn:hover {
            background: white;
        }

        .img-nav-btn.left {
            left: 10px;
        }

        .img-nav-btn.right {
            right: 10px;
        }

        @media (max-width: 500px) {
            .product-container {
                margin-top: 60px;
            }
                .thumbnail-container {
        padding: 8px 5px;
        gap: 12px;
    }

    .thumb {
        width: 70px;
        height: 70px;
    }
    
        }
    </style>
</head>

<body>

    @include('partials.navbar')

    <!-- ===================== PRODUCT SECTION ===================== -->
    <div class="product-container bg-light-brown-color">

        <!-- LEFT: GAMBAR -->
        <div class="product-left">
            <div class="main-image-wrapper">
                <button class="img-nav-btn left" id="imgPrev">❮</button>

                <img id="mainImage"
                    src="{{ asset($produk->gambar) }}"
                    class="main-image"
                    alt="{{ $produk->nama_produk }}">

                <button class="img-nav-btn right" id="imgNext">❯</button>
            </div>

            <div class="thumbnail-wrapper">
                <button class="thumb-btn left" id="thumbPrev">&#10094;</button>

                <div class="thumbnail-container" id="thumbnailScroll">

                    <!-- gambar multiple -->
                    @foreach ($produk->images as $img)
                        <img src="{{ asset($img->image_path) }}" class="thumb">
                    @endforeach
                </div>

                <button class="thumb-btn right" id="thumbNext">&#10095;</button>
            </div>

        </div>

        <!-- RIGHT: DETAIL PRODUK -->
        <div class="product-right">

            <!-- KATEGORI -->
        <p>Kategori:
            @forelse ($produk->categories as $cat)
                <span class="badge bg-secondary">{{ $cat->nama }}</span>
            @empty
                <span class="text-muted">Tidak ada kategori</span>
            @endforelse
        </p>




        <!-- NAMA PRODUK -->
        <h1 id="productName" style="margin-top:0;">
            {{ $produk->nama_produk }}
        </h1>

        <!-- JENIS KAYU -->
        @if(!empty($produk->jenis_kayu))
            <p style="font-weight:bold; margin-top:-5px;">
                Jenis Kayu: <span style="font-weight:normal;">{{ $produk->jenis_kayu }}</span>
            </p>
        @endif

            <p id="productDesc" class="desc">
                {{ $produk->deskripsi }}
            </p>

            <p class="price" id="productPrice">
                Rp {{ number_format($produk->harga, 0, ',', '.') }}
            </p>

            <div class="quantity-wrapper">

                <div class="quantity-control">
                    <button id="minusBtn" class="qty-btn">-</button>
                    <input type="number" id="quantity" value="1" min="1"/>
                    <button id="plusBtn" class="qty-btn">+</button>
                </div>

                <!-- TOMBOL ADD TO CART -->
                <button class="btn-cart" id="addCartBtn"
                    data-id="{{ $produk->id_produk }}"
                    data-price="{{ $produk->harga }}">
                    <img src="{{ asset('images/cart.png') }}" class="cart-icon">
                    <span>+ Keranjang</span>
                </button>

            </div>

            <button id="addToCart" class="btn-add">
                Lanjutkan Pemesanan
            </button>
        </div>
    </div>

    @include('partials.footer')


     <script>
        const IS_LOGGED_IN = {{ auth()->check() ? 'true' : 'false' }};
    </script>
   
    <script>

    /* PREPARE IMAGE LIST */

    let imageList = [
        @foreach($produk->images as $img)
            "{{ asset($img->image_path) }}",
        @endforeach
    ];

    if (imageList.length === 0) {
        imageList.push("{{ asset($produk->gambar) }}");
    }

    /* MAIN VARIABLES */

    let currentIndex = 0;
    const mainImg = document.getElementById("mainImage");
    const thumbnails = document.querySelectorAll(".thumb");
    const btnPrevImg = document.getElementById("imgPrev");
    const btnNextImg = document.getElementById("imgNext");

    /* UPDATE BUTTON STATES */

    function updateArrows() {
        // Disable panah kiri jika di index awal
        if (currentIndex === 0) {
            btnPrevImg.style.opacity = "0.4";
            btnPrevImg.style.pointerEvents = "none";
        } else {
            btnPrevImg.style.opacity = "1";
            btnPrevImg.style.pointerEvents = "auto";
        }

        // Disable panah kanan jika di index akhir
        if (currentIndex === imageList.length - 1) {
            btnNextImg.style.opacity = "0.4";
            btnNextImg.style.pointerEvents = "none";
        } else {
            btnNextImg.style.opacity = "1";
            btnNextImg.style.pointerEvents = "auto";
        }
    }

    // Panggil saat pertama kali halaman dibuka
    updateArrows();


    /* CLICK THUMBNAIL */

    thumbnails.forEach((thumb, index) => {
        thumb.addEventListener("click", () => {
            currentIndex = index;
            mainImg.src = imageList[currentIndex];
            updateArrows();
        });
    });


    /* MAIN IMAGE ARROWS */

    btnPrevImg.addEventListener("click", () => {
        if (currentIndex > 0) {
            currentIndex--;
            mainImg.src = imageList[currentIndex];
            updateArrows();
        }
    });

    btnNextImg.addEventListener("click", () => {
        if (currentIndex < imageList.length - 1) {
            currentIndex++;
            mainImg.src = imageList[currentIndex];
            updateArrows();
        }
    });


    /* THUMBNAIL SCROLL BUTTONS */

    const scrollBox = document.getElementById("thumbnailScroll");

    document.getElementById("thumbPrev").onclick = () =>
        scrollBox.scrollLeft -= 120;

    document.getElementById("thumbNext").onclick = () =>
        scrollBox.scrollLeft += 120;


    /* QUANTITY */

    const qtyInput = document.getElementById("quantity");

    document.getElementById("plusBtn").addEventListener("click", () => {
        qtyInput.value = parseInt(qtyInput.value) + 1;
    });

    document.getElementById("minusBtn").addEventListener("click", () => {
        if (qtyInput.value > 1) qtyInput.value--;
    });

    qtyInput.addEventListener("input", () => {
        if (qtyInput.value < 1 || qtyInput.value === "") qtyInput.value = 1;
    });

    /* CART BUTTONS */
    document.getElementById("addCartBtn").addEventListener("click", function () {

        // 1. Cek login dulu
        if (!IS_LOGGED_IN) {
            // redirect ke halaman login
            window.location.href = "{{ route('login.page') }}";
            return;
        }

        let productId = this.dataset.id;
        let price     = this.dataset.price;
        let qty       = document.getElementById("quantity").value;

        console.log("Product ID:", productId);
        console.log("Price:", price);
        console.log("Qty:", qty);


        fetch("{{ route('cart.add') }}", {
            method: "POST",
            credentials: "include", // 🔴 kirim cookie / session
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json", // 🔴 paksa Laravel balikin JSON kalau validasi error
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: qty,
                price: price
            })
        })
        .then(async (res) => {
            // Debug dulu: kalau bukan 2xx tampilkan text untuk dilihat di console
            if (!res.ok) {
                const text = await res.text();
                console.error('Response bukan 2xx:', res.status, text);
                throw new Error('HTTP status ' + res.status);
            }

            const contentType = res.headers.get("content-type") || "";
            if (!contentType.includes("application/json")) {
                const text = await res.text();
                console.error("Response bukan JSON, kemungkinan redirect / error:", text);
                throw new Error("Response bukan JSON");
            }

            return res.json();
        })
        .then(res => {
            if (res.success) {
                alert("Berhasil ditambahkan ke keranjang!");
                // window.location.href = "{{ route('cart.page') }}";
            } else {
                alert("Gagal menambahkan ke keranjang.");
            }
        })
        .catch(err => {
            console.error(err);
            alert("Terjadi kesalahan saat menambahkan ke keranjang.");
        });

    });

</script>

</body>
</html>
