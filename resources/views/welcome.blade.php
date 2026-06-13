<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Lavendora Floristry</title>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>
<body>
    <div class="beranda-petals-bloom">
        <div class="div">
            <header class="top-nav-bar">
                <div class="topnavbar-shadow"></div>
                <div class="container-14">
                    <div class="container-10">
                        <a class="text-wrapper-10" href="{{ url('/') }}" aria-label="Lavendora beranda">Lavendora</a>
                    </div>
                    <nav class="container-15" aria-label="Navigasi utama">
                        <a class="link-2" href="{{ url('/') }}" aria-current="page"><span class="text-7">Home</span></a>
                        <a class="link-3" href="{{ url('/product') }}"><span class="text-8">Products</span></a>
                        <a class="link-3" href="{{ url('/cart') }}"><span class="text-8">Cart</span></a>
                        <a class="link-3" href="{{ url('/dashboard-admin') }}"><span class="text-8">Admin</span></a>
                    </nav>
                    <div class="container-16" aria-label="Aksi pengguna">
                        <button class="button-4" type="button" aria-label="Cari">
                            <div class="img-wrapper">
                                <img class="icon-5" src="/asset/icon user.png" alt="" />
                            </div>
                        </button>
                        <a href="{{ url('/cart') }}" class="button-4" aria-label="Keranjang">
                            <div class="img-wrapper">
                                <img class="icon-3" src="/asset/cart.png" alt="" />
                            </div>
                        </a>
                    </div>
                </div>
            </header>

            <section class="hero-section" aria-label="Hero">
                <div class="container" aria-hidden="true">
                    <div class="luxury-bouquet"></div>
                    <div class="gradient"></div>
                </div>
                <div class="icon-wrapper" aria-hidden="true">
                    <img class="icon" src="{{ asset('asset/icon-6.svg') }}" alt="" />
                </div>
                <div class="container-wrapper">
                    <div class="container-2">
                        <div class="overlay-border">
                            <p class="lavendora-FLORISTRY">LAVENDORA FLORISTRY</p>
                        </div>
                        <div class="heading">
                            <h1 class="bahasa-bunga-yang">
                                <span class="text-wrapper">Bahasa Bunga yang<br /></span>
                                <span class="span">Abadi &amp; Mewah.</span>
                            </h1>
                        </div>
                        <div class="div-wrapper">
                            <p class="text">Kami mengurasi keindahan alam ke dalam rangkaian bouquet<br />premium yang dirancang khusus untuk momen paling<br />berharga Anda.</p>
                        </div>
                        <div class="container-3">
                            <a class="button" href="{{ url('/product') }}">
                                <span class="text-wrapper-2">Beli Sekarang</span>
                            </a>
                            <a class="button-2" href="{{ url('/product') }}">
                                <span class="text-2">Lihat Koleksi</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <main class="main-content">
                <section class="shop-description" aria-label="Tentang toko dan keunggulan">
                    <article class="large-text-card">
                        <div class="div">
                            <h2 class="text-wrapper-3">Kesenian dalam Setiap Tangkai</h2>
                        </div>
                        <div class="margin">
                            <div class="div">
                                <p class="di-petals-bloom-kami">Di Petals &amp; Bloom, kami percaya bahwa setiap bunga memiliki cerita.<br />Kurasi kami bukan sekadar rangkaian tanaman, melainkan sebuah<br />simfoni warna dan tekstur yang dirancang oleh florist artisanal kami.<br />Kami menggunakan bunga segar pilihan dengan kualitas terbaik,<br />dibungkus dengan estetika minimalis modern untuk memastikan<br />pesan Anda tersampaikan dengan kemewahan yang tenang.</p>
                            </div>
                        </div>
                        <div class="margin">
                            <div class="horizontal-border">
                                <div class="container-4">
                                    <div class="div">
                                        <div class="text-3">100%</div>
                                    </div>
                                    <div class="div">
                                        <div class="text-4">Bunga Segar</div>
                                    </div>
                                </div>
                                <div class="container-4">
                                    <div class="div">
                                        <div class="text-3">24h</div>
                                    </div>
                                    <div class="div">
                                        <div class="text-4">Pengiriman Cepat</div>
                                    </div>
                                </div>
                                <div class="container-4">
                                    <div class="div">
                                        <div class="text-3">Boutique</div>
                                    </div>
                                    <div class="div">
                                        <div class="text-4">Eksklusivitas</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                    <aside class="decorative-visual" aria-label="Proses kurasi bunga">
                        <div class="floral-arrangement" aria-hidden="true"></div>
                        <div class="gradient-2" aria-hidden="true"></div>
                        <div class="container-8">
                            <div class="container-9">
                                <div class="horizontal-divider"></div>
                                <div class="container-10">
                                    <div class="text-6"> THE PROCESS</div>
                                </div>
                            </div>
                            <div class="div">
                            <div class="text-wrapper-5">
                                <div class="icon-curated" aria-hidden="true"></div>
                                Cated by Hand
                            </div>
                            </div>
                        </div>
                    </aside>

                    <article class="small-feature-cards">
                        <div class="img-wrapper fresh-flower">
                            <img class="img flower-icon" src="/asset/flower.png" alt="" />
                        </div>
                        <div class="heading-2 fresh-flower-text">
                            <h3 class="text-wrapper-2">Fresh Flowers</h3>
                        </div>
                        <div class="container-5">
                            <p class="p">Bunga segar pilihan yang didatangkan setiap pagi untuk kulitas terbaik</p>
                        </div>
                    </article>

                    <article class="background-border">
                        <div class="img-wrapper">
                            <img class="ri-e-bike-line" src="/asset/motor.png" alt="" />
                        </div>
                        <div class="heading-2">
                            <h3 class="text-wrapper-2">Fast Delivery</h3>
                        </div>
                        <div class="container-6">
                            <p class="text-wrapper-4">Pengiriman aman dan cepat untuk memastikan kejutan anda sampai tepat waktu</p>
                        </div>
                    </article>

                    <article class="background-border-2">
                        <div class="img-wrapper">
                            <img class="icon-2" src="/asset/box.png" alt="" />
                        </div>
                        <div class="heading-2">
                            <h3 class="text-wrapper-2">Premium Packaging</h3>
                        </div>
                        <div class="container-7">
                            <p class="text-5">Setiap bouquet hadir dalam kemasan<br />ramah lingkungan yang elegan.</p>
                        </div>
                    </article>
                </section>

                <section class="CTA-section" aria-label="Ajakan belanja">
                    <div class="cta-background">
                        <div class="container-11">
                            <div class="frame-wrapper">
                                <div class="frame">
                                    <h2 class="siap-mengirimkan">
                                        <span class="text-wrapper-6">Siap Mengirimkan<br /></span>
                                        <span class="text-wrapper-7">Keindahan?</span>
                                    </h2>
                                </div>
                            </div>
                            <button class="button-3" type="button">
                                <div class="button-shadow"></div>
                                <span class="text-wrapper-2">Mulai Belanja Bouquet</span>
                            </button>
                        </div>
                    </div>
                </section>
            </main>

            <footer class="footer">
                <div class="container-12">
                    <section class="brand-column" aria-label="Brand">
                        <div class="div">
                            <div class="text-wrapper-3">Lavendora</div>
                        </div>
                        <div class="element-lavendora-wrapper">
                            <p class="element-lavendora">© 2026 Lavendora Floristry.<br />Artisanal Bouquets Delivered Daily.</p>
                        </div>
                    </section>
                    <nav class="links-column" aria-label="Discovery">
                        <div class="div">
                            <div class="text-wrapper-8">Discovery</div>
                        </div>
                        <div class="list">
                            <div class="div"><a class="text-wrapper-9" href="#">About Us</a></div>
                            <div class="div"><a class="text-wrapper-9" href="#">Flower Care</a></div>
                        </div>
                    </nav>
                    <nav class="links-column-2" aria-label="Support">
                        <div class="div">
                            <div class="text-wrapper-8">Support</div>
                        </div>
                        <div class="list">
                            <div class="div"><a class="text-wrapper-9" href="#">Shipping Policy</a></div>
                            <div class="div"><a class="text-wrapper-9" href="#">Contact</a></div>
                        </div>
                    </nav>
                    <section class="social-column" aria-label="Media sosial">
                        <div class="div">
                            <div class="text-wrapper-8">Follow Us</div>
                        </div>
                        <div class="container-13">
                            <a class="link" href="#" aria-label="Instagram">
                                <img class="icon-3" src="{{ asset('asset/image.svg') }}" alt="" />
                            </a>
                            <a class="link" href="#" aria-label="Social media">
                                <img class="icon-4" src="{{ asset('asset/icon-2.svg') }}" alt="" />
                            </a>
                        </div>
                    </section>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>