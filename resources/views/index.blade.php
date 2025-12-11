<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Furniture Site</title>
    <!-- normalize css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css"
        integrity="sha512-NhSC1YmyruXifcj/KFRWoC561YpHpc5Jtzgvbuzx5VozKpWvQ+4nXhPdFgmx8xqexRcpAglTj9sIBWINXa8x5w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- font awesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css"
        integrity="sha512-YWzhKL2whUzgiheMoBFwW8CKV4qpHQAEuvilg9FAn5VJUDwKZZxkJNuGM4XkWuk94WCrrwslk8yWNGmY1EduTA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- custom utilities css -->
    <link rel="stylesheet" href="{{ asset('css/utilities.css') }}">
    <!-- custom main css -->
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">

</head>

<body>

@include('partials.navbar')

<!-- ==================== HEADER ==================== -->
    <header class="header bg-light-brown flex" id="home">
        <div class="container">
            <div class="header-content grid text-center">
                <div class="header-left">
                    <div class="text-box">
                        <h1>{{ __('Desain Modern dengan Kualitas Terbaik') }}</h1>
                        <p class="text">
                            {{ __('Tingkatkan suasana ruangan dengan desain furniture modern yang dibuat dengan                            tujuan memberikan rasa nyaman pada ruangan anda') }}
                        </p>
                        <a href="#" class="btn-header text-white bg-brown">{{ __('shop now') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

<!-- ==================== MAIN ==================== -->
<main>

    <!-- ==================== TOP NEW PRODUCTS ==================== -->
        <section id="top-new-product"></section>
        <section id="new-products" class="new-products py bg-light-grey-color-shade">
            <div class="container">

                <div class="section-title text-center">
                    <h2>{{ __('top new products') }}</h2>
                    <p class="lead">{{ __('Produk terbaru dari FurnitureApik dengan kualitas terbaik.') }}</p>
                    <div class="line"></div>
                </div>

                <div class="new-products-content grid">
                    <div class="new-product-item">
                        <a href="{{ url('/productdetail/36') }}">
                            <div class="image">
                                <img src="{{ asset('images/new_product_img_1.jpg') }}" alt="">
                            </div>
                        </a>
                        <div class="info">
                            <p class="name">{{ __('Kursi Restoran') }}</p>
                            <div class="price">
                                <span class="old text-grey">{{ __('Rp300.000') }}</span>
                                <span class="new text-brown">Rp250.000<span>
                            </div>
                        </div>
                    </div>

                    <div class="new-product-item">
                        <a href="{{ url('/productdetail/34') }}">
                            <div class="image">
                                <img src="{{ asset('images/new_product_img_2.jpg') }}" alt="">
                            </div>
                        </a>
                        <div class="info">
                            <p class="name">{{ __('Kursi Minimalis Busa') }}</p>
                            <div class="price">
                                <span class="old text-grey">{{ __('Rp250.000') }}</span>
                                <span class="new text-brown">Rp200.000<span>
                            </div>
                        </div>
                    </div>

                    <div class="new-product-item">
                        <a href="{{ url('/productdetail/35') }}">
                            <div class="image">
                                <img src="{{ asset('images/new_product_img_3.jpg') }}" alt="">
                            </div>
                        </a>
                        <div class="info">
                            <p class="name">{{ __('Kursi Nakas Rumah') }}</p>
                            <div class="price">
                                <span class="old text-grey">{{ __('Rp400.000') }}</span>
                                <span class="new text-brown">Rp350.000<span>
                            </div>
                        </div>
                    </div>

                    <div class="new-product-item">
                        <a href="{{ url('/productdetail/31') }}">
                            <div class="image">
                                <img src="{{ asset('images/new_product_img_4.png') }}" alt="">
                            </div>
                        </a>
                        <div class="info">
                            <p class="name">{{ __('Brankas Key Magnetic') }}</p>
                            <div class="price">
                                <span class="old text-grey">{{ __('Rp500.000') }}</span>
                                <span class="new text-brown">Rp450.000<span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end of top new products section -->

    <!-- ==================== CATEGORY ==================== -->
    <section class="category py bg-light-brown" id="category">
        <div class="container">
            <div class="category-content grid">

                <div class="category-item"><a href="{{ url('/productdetail/27') }}">
                    <img src="{{ asset('images/category_img_1.jpg') }}">
                    <div class="category-badge bg-white text-dark flex">Set Kursi Unik</div>
                    </a>
                </div>

                <div class="category-item"><a href="{{ url('/productdetail/30') }}">
                    <img src="{{ asset('image-product/brankas 6 laci/2.jpg') }}">
                    <div class="category-badge bg-white text-dark flex">Brankas 6 Laci</div>
                    </a>
                </div>

                <div class="category-item"><a href="{{ url('/productdetail/38') }}">
                    <img src="{{ asset('images/category_img_3.jpg') }}">
                    <div class="category-badge bg-white text-dark flex">Almari Klasik</div>
                    </a>
                </div>

                <div class="category-item"><a href="{{ url('/productdetail/29') }}">
                    <img src="{{ asset('images/category_img_4.jpg') }}">
                    <div class="category-badge bg-white text-dark flex">Brankas 5 Laci</div>
                    </a>
                </div>

                <div class="category-item"><a href="{{ url('/productdetail/31') }}">
                    <img src="{{ asset('images/category_img_5.jpg') }}">
                    <div class="category-badge bg-white text-dark flex">Brankas Unik</div>
                    </a>
                </div>

                <div class="category-item"><a href="{{ url('/productdetail/39') }}">
                    <img src="{{ asset('images/category_img_6.jpg') }}">
                    <div class="category-badge bg-white text-dark flex">Set Meja Sultan</div>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- ==================== PRODUCT LIST PAGE ==================== -->
    @include('product', ['hide_navbar' => true, 'produk' => $produk, 'categories' => $categories])

    <!-- ==================== CATALOG SECTION ==================== -->
        <section class="catalog bg-brown" id="catalog">
            <div class="catalog-content grid text-center">
                <div class="catalog-left">
                    <iframe
                        src="https://www.youtube.com/embed/_9WiYbnrUp8?autoplay=0&mute=1&loop=1&playlist=_9WiYbnrUp8"
                        frameborder="0" allow="autoplay; fullscreen" allowfullscreen>
                    </iframe>
                </div>
                <div class="catalog-right text-white flex">
                    <div class="text">
                        <h1>{{ __('Interior Desain & Custom Furniture') }}</h1>
                    </div>
                    <p class="text">
                        {{ __('FurnitureApik menyediakan layanan konsultasi desain interior dan pembuatan furnitur                        khusus yang disesuaikan dengan ruang Anda. Tim FurnitureApik menggabungkan kreativitas,                        ketelitian, dan bahan berkualitas untuk menciptakan kenyamanan bagi rumah Anda.') }}
                    </p>
                    <p class="text">Dari konsep hingga pemasangan — FurnitureApik dapat mewujudkan ruang impian Anda
                        menjadi kenyataan.</p>
                </div>
            </div>
        </section>
@include('partials.footer')

</main>


<script>
    // scroll mobile
    document.addEventListener("DOMContentLoaded", () => {
        const carousels = document.querySelectorAll(".new-products-content, .category-content");
        carousels.forEach(c => {
            let isDown = false, startX, scrollLeft;
            c.addEventListener("mousedown", e => {
                isDown = true;
                startX = e.pageX - c.offsetLeft;
                scrollLeft = c.scrollLeft;
            });
            c.addEventListener("mouseleave", () => isDown = false);
            c.addEventListener("mouseup", () => isDown = false);
            c.addEventListener("mousemove", e => {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - c.offsetLeft;
                const walk = (x - startX) * 1.5;
                c.scrollLeft = scrollLeft - walk;
            });
        });
    });
</script>

<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>
