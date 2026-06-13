<!DOCTYPE html>
<html lang="id">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta charset="utf-8" />
  <title>Pesanan - Lavendora Admin</title>
  <link rel="stylesheet" href="/css/global.css" />
  <link rel="stylesheet" href="/css/pesanan.css" />
</head>
<body>
  <div class="pesanan-page">
    <!-- Sidebar Navigation -->
    <aside class="sidebar" aria-label="Sidebar navigasi">
      <div class="sidebar-header">
        <h1 class="sidebar-brand">Lavendora</h1>
      </div>
      <nav class="sidebar-nav" aria-label="Menu utama">
        <a href="/dashboard-admin" class="nav-link" aria-label="Dashboard">
          <span class="nav-icon">📊</span>
          <span>Dashboard</span>
        </a>
        <a href="/product" class="nav-link" aria-label="Produk">
          <span class="nav-icon">📦</span>
          <span>Produk</span>
        </a>
        <a href="/pesanan" class="nav-link active" aria-current="page" aria-label="Pesanan">
          <span class="nav-icon">🛒</span>
          <span>Pesanan</span>
        </a>
        <a href="/logout" class="nav-link logout" aria-label="Logout">
          <span class="nav-icon">🚪</span>
          <span>Logout</span>
        </a>
      </nav>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
      <!-- Header -->
      <header class="page-header">
        <div class="header-content">
          <h1 class="page-title">Pesanan</h1>
          <p class="page-subtitle">Kelola semua pesanan masuk</p>
        </div>
        <button class="filter-btn" type="button" aria-label="Filter semua status">
          Semua Status
        </button>
      </header>

      <!-- Orders Table -->
      <main class="orders-container" aria-label="Daftar pesanan">
        <section class="orders-table-wrapper">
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
              <!-- Order Row 1 -->
              <tr>
                <td data-label="No. Order">#ORD-006</td>
                <td data-label="Pelanggan">Abdie</td>
                <td data-label="Tanggal">18 Mei 2026</td>
                <td data-label="Total">Rp 450.000</td>
                <td data-label="Status">
                  <span class="status-badge status-pending">Menunggu</span>
                </td>
                <td data-label="Aksi">
                  <button class="action-btn" type="button" aria-label="Lihat detail pesanan #ORD-006" title="Lihat detail">
                    👁️
                  </button>
                </td>
              </tr>

              <!-- Order Row 2 -->
              <tr>
                <td data-label="No. Order">#ORD-005</td>
                <td data-label="Pelanggan">Abdie</td>
                <td data-label="Tanggal">17 Mei 2026</td>
                <td data-label="Total">Rp 750.000</td>
                <td data-label="Status">
                  <span class="status-badge status-packing">Dikemas</span>
                </td>
                <td data-label="Aksi">
                  <button class="action-btn" type="button" aria-label="Lihat detail pesanan #ORD-005" title="Lihat detail">
                    👁️
                  </button>
                </td>
              </tr>

              <!-- Order Row 3 -->
              <tr>
                <td data-label="No. Order">#ORD-004</td>
                <td data-label="Pelanggan">Abdie</td>
                <td data-label="Tanggal">16 Mei 2026</td>
                <td data-label="Total">Rp 350.000</td>
                <td data-label="Status">
                  <span class="status-badge status-processing">Diproses</span>
                </td>
                <td data-label="Aksi">
                  <button class="action-btn" type="button" aria-label="Lihat detail pesanan #ORD-004" title="Lihat detail">
                    👁️
                  </button>
                </td>
              </tr>

              <!-- Order Row 4 -->
              <tr>
                <td data-label="No. Order">#ORD-003</td>
                <td data-label="Pelanggan">Abdie</td>
                <td data-label="Tanggal">15 Mei 2026</td>
                <td data-label="Total">Rp 450.000</td>
                <td data-label="Status">
                  <span class="status-badge status-completed">Selesai</span>
                </td>
                <td data-label="Aksi">
                  <button class="action-btn" type="button" aria-label="Lihat detail pesanan #ORD-003" title="Lihat detail">
                    👁️
                  </button>
                </td>
              </tr>

              <!-- Order Row 5 -->
              <tr>
                <td data-label="No. Order">#ORD-002</td>
                <td data-label="Pelanggan">Abdie</td>
                <td data-label="Tanggal">14 Mei 2026</td>
                <td data-label="Total">Rp 250.000</td>
                <td data-label="Status">
                  <span class="status-badge status-cancelled">Dibatalkan</span>
                </td>
                <td data-label="Aksi">
                  <button class="action-btn" type="button" aria-label="Lihat detail pesanan #ORD-002" title="Lihat detail">
                    👁️
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </section>
      </main>

      <!-- Footer -->
      <footer class="page-footer">
        <p>&copy; 2026 Lavendora Admin. All rights reserved.</p>
      </footer>
    </div>
  </div>
</body>
</html>