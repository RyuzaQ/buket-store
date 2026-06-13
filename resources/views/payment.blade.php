<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Lavendora - Pembayaran</title>
  <link rel="stylesheet" href="/css/global.css" />
  <link rel="stylesheet" href="/css/cart.css" />

  <script src="https://app.sandbox.midtrans.com/snap/snap.js"
      data-client-key="{{ config('midtrans.client_key') }}"></script>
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
        <a href="/cart" class="nav-item">Cart</a>
        <a href="/dashboard" class="nav-item">Admin</a>
      </nav>
    </header>

    <main class="cart-main" style="grid-template-columns: 1fr; max-width: 600px; margin: 0 auto;">

      <section class="order-summary" aria-labelledby="payment-title">
        <div class="summary-card">

          <div class="summary-header">
            <h2 id="payment-title">Konfirmasi Pembayaran</h2>
          </div>

          <div class="summary-line">
            <span>Order ID</span>
            <span>#{{ $order->id }}</span>
          </div>

          <div class="summary-line">
            <span>Nama Penerima</span>
            <span>{{ $order->customer_name }}</span>
          </div>

          <div class="summary-line">
            <span>Status</span>
            <span>{{ ucfirst($order->status) }}</span>
          </div>

          <div class="summary-total">
            <span>Total Pembayaran</span>
            <span>Rp {{ number_format($order->total_price) }}</span>
          </div>

          <button id="pay-button" class="checkout-button" type="button">
            Bayar Sekarang
          </button>

        </div>
      </section>

    </main>

    <footer class="cart-footer">
      <div class="footer-group">
        <div>
          <p class="footer-brand">Lavendora</p>
          <p class="footer-copy">© 2026 Lavendora Floristry. Artisanal Bouquets Delivered Daily.</p>
        </div>
      </div>
    </footer>
  </div>

  <script>
    document.getElementById('pay-button').onclick = function () {
        snap.pay('{{ $snapToken }}', {
            onSuccess: function(result){
                alert("Pembayaran berhasil");
                window.location.href = '/';
            },
            onPending: function(result){
                alert("Menunggu pembayaran");
                window.location.href = '/';
            },
            onError: function(result){
                alert("Pembayaran gagal");
                console.log(result);
            },
            onClose: function(){
                alert("Anda menutup popup tanpa menyelesaikan pembayaran");
            }
        });
    };
  </script>

</body>
</html> 