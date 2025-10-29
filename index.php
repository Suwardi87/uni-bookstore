<?php
require 'config/database.php';

$search = $_GET['search'] ?? '';
$search = mysqli_real_escape_string($conn, $search);

$query = "
  SELECT b.*, p.nama AS nama_penerbit
  FROM buku b
  JOIN penerbit p ON b.id_penerbit = p.id_penerbit
  " . ($search ? "WHERE b.nama_buku LIKE '%$search%'" : "") . "
  ORDER BY b.id_buku DESC";
$result = mysqli_query($conn, $query);
$total_buku = mysqli_num_rows($result);
?>

<?php include 'layouts/header.php'; ?>
<div class="d-flex ">
<?php include 'layouts/sidebar.php'; ?>

  <div class="flex-grow-1 main-content min-vh-100">
    <div class="card shadow-lg border-0">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h2 class="mb-0 text-primary fw-bold">
            <i class="bi bi-book"></i> Daftar Buku
          </h2>
          <form class="d-flex" method="GET">
            <input type="text" class="form-control me-2" name="search" placeholder="Cari berdasarkan nama buku..." value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Cari</button>
            <?php if ($search): ?>
              <a href="index.php" class="btn btn-secondary ms-2">Reset</a>
            <?php endif; ?>
          </form>
        </div>

        <?php if ($search): ?>
          <p class="text-muted mb-3">
            Hasil pencarian untuk: <strong><?= htmlspecialchars($search) ?></strong> — Total: <?= $total_buku ?> buku
          </p>
        <?php else: ?>
          <p class="text-muted mb-3">Total Buku: <strong><?= $total_buku ?></strong></p>
        <?php endif; ?>

        <?php if ($total_buku > 0): ?>
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
              <thead class="table-primary text-center">
                <tr>
                  <th>ID Buku</th>
                  <th>Kategori</th>
                  <th>Nama Buku</th>
                  <th>Harga</th>
                  <th>Stok</th>
                  <th>Penerbit</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                  <td class="fw-semibold text-center"><?= $row['id_buku']; ?></td>
                  <td class="text-center">
                    <?php
                    $kategoriClass = match($row['kategori']) {
                      'Keilmuan' => 'bg-info text-white',
                      'Bisnis'   => 'bg-danger text-white',
                      default    => 'bg-secondary text-white'
                    };
                    ?>
                    <span class="badge <?= $kategoriClass ?>"><?= htmlspecialchars($row['kategori']); ?></span>
                  </td>
                  <td><?= htmlspecialchars($row['nama_buku']); ?></td>
                  <td class="text-end">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                  <td class="text-center">
                    <?php if ($row['stok'] <= 15): ?>
                      <span class="text-danger fw-bold"><?= $row['stok']; ?> ⚠️</span>
                    <?php else: ?>
                      <span class="text-success fw-semibold"><?= $row['stok']; ?></span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center"><?= htmlspecialchars($row['nama_penerbit']); ?></td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="alert alert-warning text-center mt-3">
            ❌ Tidak ada data buku yang ditemukan.
          </div>
        <?php endif; ?>
      </div>
    </div>
</div>
</div>
<?php include 'layouts/footer.php'; ?>
<?php mysqli_close($conn); ?>
