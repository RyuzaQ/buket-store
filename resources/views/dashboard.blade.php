<!DOCTYPE html>
<html lang="en">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta charset="utf-8" />
  <title>Lavendora Admin Dashboard</title>
  <link rel="stylesheet" href="/css/global.css" />
  <link rel="stylesheet" href="/css/styleguide.css" />
  <link rel="stylesheet" href="/css/style.css" />
</head>
<body>
  <div class="dash-board-admin">
    <aside class="dashboard-sidebar" aria-label="Sidebar navigation">
      <div class="sidebar-brand">Lavendora</div>
      <nav class="sidebar-nav" aria-label="Primary navigation">
        <a href="/dashboard-admin" class="sidebar-link active" aria-current="page">Dashboard</a>
        <a href="/product" class="sidebar-link">Produk</a>
        <a href="/pesanan" class="sidebar-link">Pesanan</a>
      </nav>
      <button type="button" class="logout-button" aria-label="Logout">
        <img class="logout-icon" src="/img/log-out.svg" alt="" aria-hidden="true" />
        <span>Logout</span>
      </button>
    </aside>

    <main class="dashboard-main" aria-label="Admin dashboard content">
      <section class="dashboard-header">
        <div>
          <h1 class="dashboard-title">Dashboard</h1>
          <p class="dashboard-subtitle">Selamat datang admin!</p>
        </div>
      </section>

      <section class="summary-grid" aria-label="Ringkasan dashboard">
        <article class="summary-card" aria-labelledby="total-produk-label">
    <p id="total-produk-label" class="summary-card-label">Total Produk</p>
    <h2 class="summary-card-value">{{ $totalProduk }}</h2>
    <p class="summary-card-note">Produk Aktif</p>
</article>

<article class="summary-card" aria-labelledby="total-pemesanan-label">
    <p id="total-pemesanan-label" class="summary-card-label">Total Pemesanan</p>
    <h2 class="summary-card-value">{{ $totalPesanan }}</h2>
    <p class="summary-card-note">Pesanan baru</p>
</article>

<article class="summary-card" aria-labelledby="total-pendapatan-label">
    <p id="total-pendapatan-label" class="summary-card-label">Total Pendapatan</p>
    <h2 class="summary-card-value">Rp {{ number_format($totalPendapatan) }}</h2>
    <p class="summary-card-note">Bulan ini</p>
</article>
      </section>

      <section class="orders-section" aria-labelledby="orders-heading">
        <div class="section-title-row">
          <div>
            <h2 id="orders-heading">Pesanan Terakhir</h2>
            <p class="section-description">Ringkasan pesanan terbaru untuk dipantau.</p>
          </div>
        </div>

        <div class="orders-table-wrapper">
          <table class="orders-table" role="table">
            <thead>
              <tr>
                <th scope="col">No. Order</th>
                <th scope="col">Pelanggan</th>
                <th scope="col">Tanggal</th>
                <th scope="col">Total</th>
                <th scope="col">Status</th>
                <th scope="col">Aksi</th>
              </tr>
            </thead>
            <tbody>
@forelse($recentOrders as $order)
    <tr>
        <td>#ORD-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</td>
        <td>{{ $order->customer_name }}</td>
        <td>{{ $order->created_at->translatedFormat('d F Y') }}</td>
        <td>Rp {{ number_format($order->total_price) }}</td>
        <td>
            <span class="status-badge status-{{ $order->status }}">
                {{ ucfirst($order->status) }}
            </span>
        </td>
        <td>
            <button type="button" class="action-button" aria-label="Lihat detail pesanan ORD-{{ $order->id }}">👁️</button>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" style="text-align:center;">Belum ada pesanan.</td>
    </tr>
@endforelse
</tbody>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>
</body>
</html>
