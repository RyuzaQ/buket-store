<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Lavendora Cart</title>
  <link rel="stylesheet" href="/css/global.css" />
  <link rel="stylesheet" href="/css/cart.css" />
</head>
<body>
  <div class="cart-page">
    <header class="cart-header">
      <div class="cart-brand">
        <a href="/" class="brand-link">Lavendora</a>
      </div>
      <nav class="cart-nav" aria-label="Navigasi utama">
        <a href="/" class="nav-item">Home</a>
        <a href="/product" class="nav-item">Products</a>
        <a href="/cart" class="nav-item nav-item-active" aria-current="page">Cart</a>
        <a href="/dashboard" class="nav-item">Admin</a>
      </nav>
      <div class="cart-actions">
        <a href="/cart" class="icon-button" aria-label="Keranjang">
          <img src="/asset/cart.png" alt="Cart" />
        </a>
      </div>
    </header>

    <main class="cart-main">


@php

$total = 0;

foreach(session('cart', []) as $item){
    $total += $item['price'] * $item['quantity'];
}

$shipping = 20000;
$tax = $total * 0.11;
$grandTotal = $total + $shipping + $tax;

@endphp
      
      <section class="cart-details" aria-labelledby="details-title">
        
    <div class="section-header">
        <h1 id="details-title">Detail Produk</h1>
        <p class="section-subtitle">
            Produk yang akan Anda pesan.
        </p>
    </div>

    @foreach(session('cart', []) as $id => $item)

    <div class="product-card">

        <img
            src="{{ asset('storage/'.$item['image']) }}"
            class="product-card-image">

        <div class="product-card-info">

            <h3>{{ $item['name'] }}</h3>

            <p>
                Qty : {{ $item['quantity'] }}
            </p>

            <p>
                Rp {{ number_format($item['price']) }}
            </p>

        </div>

    </div>

    @endforeach

</section>

      <aside class="order-summary" aria-labelledby="order-summary-title">
        <div class="summary-card">
          <div class="summary-header">
            <h2 id="order-summary-title">Order Summary</h2>
          </div>
          @php
$total = 0;
@endphp

@foreach(session('cart', []) as $id => $item)

@php
$total += $item['price'] * $item['quantity'];
@endphp

<div class="product-summary">

    <img class="product-image"
         src="{{ asset('storage/'.$item['image']) }}"
         width="80">

    <div>

        <p class="product-name">
            {{ $item['name'] }}
        </p>

        <p class="product-quantity">
            Qty: {{ $item['quantity'] }}
        </p>

    </div>

    <div class="product-price">

        Rp {{ number_format($item['price']) }}

    </div>

</div>

@endforeach

          <div class="summary-line">
            <span>Subtotal</span>
            <span>
    Rp {{ number_format($total) }}
</span>
          </div>
          <div class="summary-line">
            <span>Shipping</span>
            <span>Rp 20.000</span>
          </div>
          <div class="summary-line">
            <span>Tax (PPN 11%)</span>
            <span>Rp {{ number_format($tax) }}</span>
          </div>
          <div class="summary-total">
            <span>Total</span>
            <span>Rp {{ number_format($grandTotal) }}</span>
          </div>

<form action="/checkout" method="POST">

    @csrf

    <div class="form-group">

        <label>Nama Penerima</label>

        <input
            type="text"
            name="customer_name"
            required>

    </div>

    <div class="form-group">

        <label>Nomor Telepon</label>

        <input
            type="text"
            name="phone"
            required>

    </div>

    <div class="form-group">

        <label>Alamat Pengiriman</label>

        <textarea
            name="address"
            required></textarea>

    </div>

    <input
        type="hidden"
        name="total_price"
        value="{{ $grandTotal }}">

              <button class="checkout-button" type="submit" aria-label="Place order">Place Order</button>

</form>
          

        </div>
      </aside>
    </main>

    <footer class="cart-footer">
      <div class="footer-group">
        <div>
          <p class="footer-brand">Lavendora</p>
          <p class="footer-copy">© 2026 Lavendora Floristry. Artisanal Bouquets Delivered Daily.</p>
        </div>
        <div class="footer-links">
          <div>
            <p class="footer-title">Service</p>
            <a href="#">About Us</a>
            <a href="#">Flower Care</a>
          </div>
          <div>
            <p class="footer-title">Support</p>
            <a href="#">Shipping Policy</a>
            <a href="#">Contact</a>
          </div>
        </div>
        <div>
          <p class="footer-title">Connect</p>
          <div class="footer-socials">
            <a href="#" aria-label="Instagram"><img src="<?= asset('asset/icon-3.svg') ?>" alt="Instagram" /></a>
            <a href="#" aria-label="Social media"><img src="<?= asset('asset/icon.svg') ?>" alt="Social" /></a>
          </div>
        </div>
      </div>
    </footer>
  </div>
</body>
</html>