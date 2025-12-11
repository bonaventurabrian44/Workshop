<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Produk Furniture</title>
    <link rel="stylesheet" href="{{ asset('css/utilities.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
  <style>
 /* RESET */
*, *::before, *::after {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: "NotoIKEA", sans-serif;
    background: #fff;
    color: #222;
}

.product-page {
    padding-top: 20px;
    padding-bottom: 50px;
}


/* LAYOUT */
.container {
    width: 90%;
    max-width: 1200px;
    margin: auto;
}

/* TITLE */
.section-title {
    text-align: center;
    font-size: 32px;
    margin-bottom: 25px;
    font-weight: 700;
}

/* FILTER BUTTONS */
.filter-list {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-bottom: 35px;
}

.filter-btn {
    text-decoration: none;
    font-size: 16px;
    color: #444;
    transition: 0.3s;
}

.filter-btn.active {
    color: #c28845;
    font-weight: bold;
}

.filter-btn:hover {
    color: #c28845;
}

/* PRODUCT GRID */
.product-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    max-width: 1200px;     /* batasi lebar grid */
    margin: 0 auto;        /* biar grid tetap di tengah */
    gap: 35px;
}

/* PRODUCT CARD */
.product-card {
    padding: 12px;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: 0.2s ease;
    text-align: center;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 12px rgba(0,0,0,0.15);
}

/* FULL IMAGE FIX — FOTO SELALU FULL TANPA TERPOTONG */
.img-holder {
    width: 100%;
    padding-top: 100%;            /* membuat area square, 1:1 */
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    background: #eee;
}

.img-holder img {
    position: absolute;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;            /* foto penuh & proporsional */
}

/* PRODUCT TEXT */
.card-title {
    margin-top: 14px;
    font-size: 18px;
    font-weight: 600;
    color: #222;
}

.card-title a {
    text-decoration: none;
    color: inherit;
}

.card-title a:hover {
    color: #c28845;
}

.card-price {
    margin-top: 6px;
    font-size: 17px;
    color: #c28845;
    font-weight: bold;
}

/* FILTER LOGIC */
/* .product-list li {
    display: block !important;
} */
/* === RESPONSIVE UNTUK WIDTH 375px (iPhone 11 dsb) === */
@media (max-width: 380px) {

    /* Perkecil judul */
    .section-title {
        font-size: 22px;      /* dari 32px jadi lebih halus */
        margin-bottom: 18px;
    }

    /* Grid 2 kolom */
    .product-list {
        grid-template-columns: repeat(2, 1fr);  /* FIX 2 KOLOM */
        gap: 18px;                              /* jarak diperkecil */
    }

    /* Perkecil card */
    .product-card {
        padding: 8px;
        border-radius: 10px;
    }

    /* Perkecil ukuran foto sedikit */
    .img-holder {
        border-radius: 10px;
    }

    /* Tulisan nama produk */
    .card-title {
        font-size: 14px;
        margin-top: 10px;
    }

    /* Harga produk */
    .card-price {
        font-size: 14px;
    }
}

    </style>


</head>

<body>

    @if(!isset($hide_navbar))
        @include('partials.navbar')
    @endif

    <main class="product-page">
        <section class="section product" id="product">
            <div class="container">

                <h2 class="section-title">Produk FurnitureApik</h2>

                <!-- FILTER BUTTONS -->
                <ul class="filter-list">
                    <li><a href="#" class="filter-btn active" data-filter="all">All</a></li>
                    @foreach($categories as $cat)
                        <li>
                            <a href="#" class="filter-btn" data-filter="{{ strtolower(str_replace(' ', '-', $cat->nama)) }}">
                                {{ $cat->nama }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <!-- PRODUCT GRID -->
                <ul class="product-list">

                    @forelse ($produk as $p)
                    @php
                        $katList = $p->categories->pluck('nama')->toArray();
                    @endphp

                    <li class="{{ implode(' ', array_map(fn($x) => strtolower(str_replace(' ', '-', $x)), $katList)) }}">

                        <div class="product-card">

                            <a href="{{ route('productdetail.page', $p->id_produk) }}">
                                <figure class="img-holder">
                                    <img src="{{ asset($p->gambar) }}"
                                        alt="{{ $p->nama_produk }}"
                                        onerror="this.src='https://via.placeholder.com/300?text=No+Image';">
                                </figure>
                            </a>

                            <h3 class="card-title">
                                <a href="{{ route('productdetail.page', $p->id_produk) }}">
                                    {{ $p->nama_produk }}
                                </a>
                            </h3>

                            <div class="card-price">
                                Rp{{ number_format($p->harga, 0, ',', '.') }}
                            </div>

                        </div>
                    </li>
                    @empty
                        <p class="text-center" style="grid-column:1 / -1;">Belum ada produk.</p>
                    @endforelse

                </ul>

            </div>
        </section>
    </main>

    <!-- FILTER JS -->
    <script>
        document.querySelectorAll(".filter-btn").forEach(btn => {

            btn.addEventListener("click", e => {
                e.preventDefault();

                // aktifkan tombol
                document.querySelector(".filter-btn.active")?.classList.remove("active");
                btn.classList.add("active");

                const filter = btn.dataset.filter;

                document.querySelectorAll(".product-list li").forEach(item => {
                    if (filter === "all" || item.classList.contains(filter)) {
                        item.style.display = "block";
                    } else {
                        item.style.display = "none";
                    }
                });
            });

        });

        // === AUTO SELECT 'ALL' ON FIRST LOAD ===
        window.addEventListener("DOMContentLoaded", () => {
            const defaultBtn = document.querySelector('.filter-btn[data-filter="all"]');
            if (defaultBtn) defaultBtn.click();
        });
        </script>


</body>

</html>
