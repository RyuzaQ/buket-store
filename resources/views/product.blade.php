<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<meta charset="utf-8" />
<title>Lavendora Products</title>
<link rel="stylesheet" href="/css/global.css">
<link rel="stylesheet" href="/css/styleguide.css">
<link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="frame beranda-petals-bloom" data-colors-mode="light">
<header class="top-nav-bar">
<div class="container-15">
<div class="container-16">
<div class="div-wrapper-2">
<a class="text-wrapper-10" href="#" aria-label="Lavendora home">Lavendora</a>
</div>
<nav class="container-17" aria-label="Primary navigation">
<a class="link-2" href="{{ url('/') }}" aria-current="page"><span class="text-7">Home</span></a>
                        <a class="link-3" href="{{ url('/product') }}"><span class="text-8">Products</span></a>
                        <a class="link-3" href="{{ url('/cart') }}"><span class="text-8">Checkout</span></a>
                        <a class="link-3" href="{{ url('/dashboard') }}"><span class="text-8">Admin</span></a>
</nav>
</div>
<img class="container-18" src="/asset/container.svg" alt="Cart and account icons" />
</div>
</header>
<main class="main main-content">
<section class="header-hero-title" aria-labelledby="collection-title">
<div class="container">
<div class="div-wrapper">
<p class="text">OUR COLLECTION</p>
</div>
<div class="div-wrapper">
<h1 class="text-wrapper" id="collection-title">Artisanal Bouquets</h1>
</div>
</div>
<div class="div">
<p class="p">Each arrangement is a handcrafted narrative of beauty,<br/>sourced from sustainable gardens and curated for life's most<br/>poetic moments.</p>
</div>
</section>
<section class="section-category" aria-label="Product categories">
<button class="button" type="button" aria-pressed="true">
<div class="button-shadow"></div>
<span class="text-2">All Flowers</span>
</button>
</section>

<section class="section-product-grid" aria-label="Product listing">
@foreach($products as $product)

<article class="product-card">

    <div class="container-5">

        <img
            src="{{ asset('storage/'.$product->image) }}"
            width="250">

    </div>

    <div class="container-6">

        <div class="margin">

            <div class="paragraph">

                <h2 class="text-wrapper-2">
                    {{ $product->name }}
                </h2>

                <p class="text-wrapper-3">
                    Rp {{ number_format($product->price,0,',','.') }}
                </p>

            </div>

        </div>

        <div class="container-4">

            <a href="/add-to-cart/{{ $product->id }}">
    Checkout
</a>

        </div>

    </div>

</article>

@endforeach
</section>
<div class="pagination-load-more">
<button class="button-4" type="button" aria-label="Load more artisanal works">
<span class="text-6">Load More Artisanal Works</span>
<div class="img-wrapper">
<img class="img" src="/asset/icon-4.svg" alt="" aria-hidden="true" />
</div>
</button>
</div>
</main>
<footer class="footer">
<div class="container-7">
<section class="container-8" aria-label="Brand information">
<div class="div-wrapper">
<p class="text-wrapper-6">Lavendora</p>
</div>
<div class="elevating-the-art-of-wrapper">
<p class="text-wrapper-4">Elevating the art of gifting through<br/>ethereal compositions and botanical<br/>sophistication.</p>
</div>
</section>
<nav class="container-9" aria-label="Explore">
<div class="div-wrapper">
<h2 class="text-wrapper-7">Explore</h2>
</div>
<div class="div-2">
<a class="item" href="#"><span class="text-wrapper-8">About Us</span></a>
<a class="item" href="#"><span class="text-wrapper-8">Flower Care</span></a>
<a class="item" href="#"><span class="text-wrapper-8">Shipping Policy</span></a>
<a class="item" href="#"><span class="text-wrapper-8">Contact</span></a>
</div>
</nav>
<section class="container-10" aria-label="Socials">
<div class="div-wrapper">
<h2 class="text-wrapper-7">Socials</h2>
</div>
<img class="container-11" src="/asset/container-2.svg" alt="Social media icons" />
</section>
<section class="container-12" aria-label="Newsletter subscription">
<div class="div-wrapper">
<h2 class="text-wrapper-7">Newsletter</h2>
</div>
<form class="div-2" action="#" method="post">
<label class="input" for="newsletter-email">
<input class="container-13" id="newsletter-email" name="email" placeholder="Email Address" type="email" autocomplete="email" aria-label="Email Address" />
</label>
<button class="button-5" type="submit">
<span class="text-2">SUBSCRIBE</span>
</button>
</form>
</section>
</div>
<div class="horizontal-border">
<div class="container-14">
<p class="text-wrapper-9">© 2026 Lavendora Floristry. Artisanal Bouquets Delivered Daily.</p>
</div>
</div>
</footer>
</div>
</body>
</html>