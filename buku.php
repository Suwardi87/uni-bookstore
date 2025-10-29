<?php
require 'config/database.php';

$message = '';
$message_type = '';

// ======== CRUD BUKU ========

// Tambah Buku
if (isset($_POST['add_buku'])) {
    $id_buku = mysqli_real_escape_string($conn, $_POST['id_buku']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $nama_buku = mysqli_real_escape_string($conn, $_POST['nama_buku']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    $id_penerbit = mysqli_real_escape_string($conn, $_POST['id_penerbit']);

    $check = mysqli_query($conn, "SELECT id_buku FROM buku WHERE id_buku = '$id_buku'");
    if (mysqli_num_rows($check) > 0) {
        $message = "❌ ID Buku sudah ada!";
        $message_type = "danger";
    } else {
        $insert = mysqli_query($conn, "INSERT INTO buku (id_buku, kategori, nama_buku, harga, stok, id_penerbit)
                                       VALUES ('$id_buku', '$kategori', '$nama_buku', $harga, $stok, '$id_penerbit')");
        $message = $insert ? "✅ Buku berhasil ditambahkan!" : "❌ Error: " . mysqli_error($conn);
        $message_type = $insert ? "success" : "danger";
    }
}

// Edit Buku
if (isset($_POST['edit_buku'])) {
    $id_buku = mysqli_real_escape_string($conn, $_POST['id_buku']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $nama_buku = mysqli_real_escape_string($conn, $_POST['nama_buku']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    $id_penerbit = mysqli_real_escape_string($conn, $_POST['id_penerbit']);

    $update = mysqli_query($conn, "UPDATE buku SET kategori='$kategori', nama_buku='$nama_buku',
                                   harga=$harga, stok=$stok, id_penerbit='$id_penerbit'
                                   WHERE id_buku='$id_buku'");
    $message = $update ? "✅ Buku berhasil diperbarui!" : "❌ Error: " . mysqli_error($conn);
    $message_type = $update ? "success" : "danger";
}

// Hapus Buku
if (isset($_GET['delete_buku'])) {
    $id_buku = mysqli_real_escape_string($conn, $_GET['delete_buku']);
    $delete = mysqli_query($conn, "DELETE FROM buku WHERE id_buku='$id_buku'");
    $message = $delete ? "✅ Buku berhasil dihapus!" : "❌ Error: " . mysqli_error($conn);
    $message_type = $delete ? "success" : "danger";
}

// Ambil data untuk edit
$edit_buku = null;
if (isset($_GET['edit_buku'])) {
    $id_buku = mysqli_real_escape_string($conn, $_GET['edit_buku']);
    $result = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku='$id_buku'");
    $edit_buku = mysqli_fetch_assoc($result);
}

// Query data buku
$buku_result = mysqli_query($conn, "SELECT b.*, p.nama AS nama_penerbit FROM buku b 
                                   JOIN penerbit p ON b.id_penerbit = p.id_penerbit 
                                   ORDER BY b.id_buku DESC");
?>

<?php include 'layouts/header.php'; ?>
<div class="d-flex min-vh-100">
  <?php include 'layouts/sidebar.php'; ?>
  <div class="flex-grow-1 main-content">
    <div class="container py-4">
      <h2 class="text-primary fw-bold mb-4"><i class="fas fa-book me-2"></i> Pengelolaan Buku</h2>

      <?php if ($message): ?>
        <div class="alert alert-<?= $message_type ?>"><?= $message ?></div>
      <?php endif; ?>

      <!-- Form Tambah/Edit -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
          <?= $edit_buku ? 'Edit Buku' : 'Tambah Buku Baru'; ?>
        </div>
        <div class="card-body">
          <form method="POST">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">ID Buku</label>
                <input type="text" name="id_buku" class="form-control"
                       value="<?= $edit_buku ? htmlspecialchars($edit_buku['id_buku']) : '' ?>"
                       <?= $edit_buku ? 'readonly' : '' ?> required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                  <option value="">- Pilih Kategori -</option>
                  <?php foreach (['Keilmuan', 'Bisnis', 'Novel'] as $kategori): ?>
                    <option value="<?= $kategori ?>" <?= $edit_buku && $edit_buku['kategori'] == $kategori ? 'selected' : '' ?>>
                      <?= $kategori ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label">Nama Buku</label>
                <input type="text" name="nama_buku" class="form-control"
                       value="<?= $edit_buku ? htmlspecialchars($edit_buku['nama_buku']) : '' ?>" required>
              </div>
              <div class="col-md-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control"
                       value="<?= $edit_buku ? $edit_buku['harga'] : '' ?>" required>
              </div>
              <div class="col-md-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control"
                       value="<?= $edit_buku ? $edit_buku['stok'] : '' ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Penerbit</label>
                <select name="id_penerbit" class="form-select" required>
                  <option value="">- Pilih Penerbit -</option>
                  <?php
                  $penerbit = mysqli_query($conn, "SELECT * FROM penerbit");
                  while ($p = mysqli_fetch_assoc($penerbit)): ?>
                    <option value="<?= $p['id_penerbit'] ?>"
                      <?= $edit_buku && $edit_buku['id_penerbit'] == $p['id_penerbit'] ? 'selected' : '' ?>>
                      <?= htmlspecialchars($p['nama']); ?>
                    </option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>

            <div class="mt-3">
              <button type="submit" name="<?= $edit_buku ? 'edit_buku' : 'add_buku'; ?>" class="btn btn-success">
                <?= $edit_buku ? '💾 Update' : '➕ Tambah'; ?>
              </button>
              <?php if ($edit_buku): ?>
                <a href="buku.php" class="btn btn-secondary">Batal</a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>

      <!-- Table Buku -->
      <div class="card shadow-sm">
        <div class="card-header bg-info text-white">
          Daftar Buku (<?= mysqli_num_rows($buku_result); ?>)
        </div>
        <div class="card-body table-responsive">
          <table class="table table-hover table-striped align-middle">
            <thead class="table-light text-center">
              <tr>
                <th>ID</th>
                <th>Nama Buku</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Penerbit</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = mysqli_fetch_assoc($buku_result)): ?>
              <tr>
                <td><?= $row['id_buku']; ?></td>
                <td><?= htmlspecialchars($row['nama_buku']); ?></td>
                <td><?= htmlspecialchars($row['kategori']); ?></td>
                <td class="text-end">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td class="text-center"><?= $row['stok']; ?></td>
                <td><?= htmlspecialchars($row['nama_penerbit']); ?></td>
                <td class="text-center">
                  <a href="buku.php?edit_buku=<?= $row['id_buku']; ?>" class="btn btn-sm btn-warning">Edit</a>
                  <a href="buku.php?delete_buku=<?= $row['id_buku']; ?>" class="btn btn-sm btn-danger"
                     onclick="return confirm('Hapus buku <?= htmlspecialchars($row['nama_buku']); ?>?')">Hapus</a>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include 'layouts/footer.php'; ?>
<?php mysqli_close($conn); ?>
