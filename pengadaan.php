<?php
require 'config/database.php';

// Ambil buku stok <= 15
$query = "SELECT b.*, p.nama AS nama_penerbit, p.telepon, p.alamat, p.kota
          FROM buku b
          JOIN penerbit p ON b.id_penerbit = p.id_penerbit
          WHERE b.stok <= 15
          ORDER BY b.stok ASC, b.id_buku ASC";
$result = mysqli_query($conn, $query);
$total_perlu_pesan = mysqli_num_rows($result);

// Total stok
$stok_query = "SELECT SUM(stok) AS total_stok FROM buku WHERE stok <= 15";
$stok_data = mysqli_fetch_assoc(mysqli_query($conn, $stok_query));
$total_stok_minimal = $stok_data['total_stok'] ?? 0;

// Total biaya pengadaan
$cost_query = "SELECT SUM(harga * stok) AS total_cost FROM buku WHERE stok <= 15";
$cost_data = mysqli_fetch_assoc(mysqli_query($conn, $cost_query));
$total_cost = $cost_data['total_cost'] ?? 0;
?>

<?php include 'layouts/header.php'; ?>

<div class="d-flex min-vh-100">
  <?php include 'layouts/sidebar.php'; ?>
  <div class="flex-grow-1 main-content">
    <div class="container py-4">

      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary fw-bold"><i class="fas fa-truck me-2"></i> Laporan Pengadaan Buku</h2>
        <button class="btn btn-outline-secondary d-print-none" onclick="window.print()">
          <i class="fas fa-print"></i> Cetak
        </button>
      </div>

      <!-- Statistik -->
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <div class="card border-danger shadow-sm">
            <div class="card-body text-center">
              <h5 class="text-danger fw-bold mb-1">Buku Perlu Dipesan</h5>
              <h2 class="fw-bold text-dark"><?= $total_perlu_pesan ?></h2>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card border-warning shadow-sm">
            <div class="card-body text-center">
              <h5 class="text-warning fw-bold mb-1">Total Stok Minimal</h5>
              <h2 class="fw-bold text-dark"><?= $total_stok_minimal ?></h2>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card border-success shadow-sm">
            <div class="card-body text-center">
              <h5 class="text-success fw-bold mb-1">Estimasi Biaya Pengadaan</h5>
              <h2 class="fw-bold text-dark">Rp <?= number_format($total_cost, 0, ',', '.'); ?></h2>
            </div>
          </div>
        </div>
      </div>

      <!-- Keterangan -->
      <div class="alert alert-info shadow-sm">
        <i class="fas fa-info-circle me-2"></i>
        Laporan ini menampilkan buku dengan stok <strong>≤ 15 unit</strong> yang perlu segera dilakukan pengadaan.
      </div>

      <?php if ($total_perlu_pesan > 0): ?>
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">
          Daftar Buku yang Perlu Pengadaan
        </div>
        <div class="card-body table-responsive">
          <table class="table table-hover table-striped align-middle">
            <thead class="table-light text-center">
              <tr>
                <th>No</th>
                <th>ID Buku</th>
                <th>Nama Buku</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Penerbit</th>
                <th>Alamat Penerbit</th>
                <th>Telepon</th>
                <th>Harga Satuan</th>
                <th>Estimasi Biaya</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              while ($row = mysqli_fetch_assoc($result)):
                $est_biaya = $row['harga'] * $row['stok'];
              ?>
              <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['id_buku']); ?></td>
                <td><?= htmlspecialchars($row['nama_buku']); ?></td>
                <td class="text-center">
                  <span class="badge 
                    <?= $row['kategori'] == 'Keilmuan' ? 'bg-info' : 
                        ($row['kategori'] == 'Bisnis' ? 'bg-danger' : 'bg-secondary'); ?>">
                    <?= htmlspecialchars($row['kategori']); ?>
                  </span>
                </td>
                <td class="text-center">
                  <?php if ($row['stok'] <= 10): ?>
                    <span class="badge bg-danger"><?= $row['stok']; ?> ⚠️</span>
                  <?php else: ?>
                    <span class="badge bg-warning text-dark"><?= $row['stok']; ?></span>
                  <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['nama_penerbit']); ?></td>
                <td><?= htmlspecialchars($row['alamat']); ?>, <?= htmlspecialchars($row['kota']); ?></td>
                <td><?= htmlspecialchars($row['telepon']); ?></td>
                <td class="text-end">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td class="text-end fw-bold">Rp <?= number_format($est_biaya, 0, ',', '.'); ?></td>
              </tr>
              <?php endwhile; ?>
            </tbody>
            <tfoot class="table-dark text-white">
              <tr>
                <td colspan="9" class="text-end fw-bold">TOTAL ESTIMASI BIAYA PENGADAAN:</td>
                <td class="text-end fw-bold">Rp <?= number_format($total_cost, 0, ',', '.'); ?></td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
      <?php else: ?>
        <div class="alert alert-success text-center shadow-sm mt-4">
          ✅ Semua buku memiliki stok optimal (> 15). Tidak ada pengadaan yang diperlukan.
        </div>
      <?php endif; ?>

      <!-- Signature -->
      <div class="d-none d-print-block mt-5 text-end pe-5">
        <p class="fw-bold">Bandung, <?= date('d F Y'); ?></p>
        <p>Mengetahui,</p>
        <br><br><br>
        <p class="border-top border-dark d-inline-block w-25 fw-bold">Admin Perpus</p>
      </div>

    </div>
  </div>
</div>

<?php include 'layouts/footer.php'; ?>
<?php mysqli_close($conn); ?>
