<?php
require 'config/database.php';

$message = '';
$message_type = '';

// CRUD PENERBIT
if (isset($_POST['add_penerbit'])) {
    $id = $_POST['id_penerbit'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $kota = $_POST['kota'];
    $telepon = $_POST['telepon'];

    $exists = mysqli_query($conn, "SELECT * FROM penerbit WHERE id_penerbit='$id'");
    if (mysqli_num_rows($exists) > 0) {
        $message = "❌ ID Penerbit sudah ada!";
        $message_type = "danger";
    } else {
        $insert = mysqli_query($conn, "INSERT INTO penerbit VALUES('$id','$nama','$alamat','$kota','$telepon')");
        $message = $insert ? "✅ Penerbit berhasil ditambahkan!" : "❌ Gagal menambah data!";
        $message_type = $insert ? "success" : "danger";
    }
}

if (isset($_POST['edit_penerbit'])) {
    $id = $_POST['id_penerbit'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $kota = $_POST['kota'];
    $telepon = $_POST['telepon'];

    $update = mysqli_query($conn, "UPDATE penerbit SET nama='$nama', alamat='$alamat', kota='$kota', telepon='$telepon' WHERE id_penerbit='$id'");
    $message = $update ? "✅ Penerbit diperbarui!" : "❌ Gagal memperbarui!";
    $message_type = $update ? "success" : "danger";
}

if (isset($_GET['delete_penerbit'])) {
    $id = $_GET['delete_penerbit'];
    $check = mysqli_query($conn, "SELECT COUNT(*) AS c FROM buku WHERE id_penerbit='$id'");
    $c = mysqli_fetch_assoc($check)['c'];
    if ($c > 0) {
        $message = "❌ Tidak dapat dihapus, masih digunakan oleh $c buku!";
        $message_type = "danger";
    } else {
        $delete = mysqli_query($conn, "DELETE FROM penerbit WHERE id_penerbit='$id'");
        $message = $delete ? "✅ Penerbit dihapus!" : "❌ Gagal hapus data!";
        $message_type = $delete ? "success" : "danger";
    }
}

$edit = null;
if (isset($_GET['edit_penerbit'])) {
    $id = $_GET['edit_penerbit'];
    $res = mysqli_query($conn, "SELECT * FROM penerbit WHERE id_penerbit='$id'");
    $edit = mysqli_fetch_assoc($res);
}

$result = mysqli_query($conn, "SELECT * FROM penerbit ORDER BY id_penerbit");
?>

<?php include 'layouts/header.php'; ?>
<div class="d-flex min-vh-100">
  <?php include 'layouts/sidebar.php'; ?>
  <div class="flex-grow-1 main-content">
    <div class="container py-4">
      <h2 class="text-primary fw-bold mb-4"><i class="fas fa-building me-2"></i> Pengelolaan Penerbit</h2>

      <?php if ($message): ?>
        <div class="alert alert-<?= $message_type ?>"><?= $message ?></div>
      <?php endif; ?>

      <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white"><?= $edit ? 'Edit Penerbit' : 'Tambah Penerbit Baru' ?></div>
        <div class="card-body">
          <form method="POST">
            <div class="row g-3">
              <div class="col-md-3">
                <label class="form-label">ID Penerbit</label>
                <input type="text" name="id_penerbit" class="form-control"
                       value="<?= $edit ? $edit['id_penerbit'] : '' ?>" <?= $edit ? 'readonly' : '' ?> required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" value="<?= $edit ? $edit['nama'] : '' ?>" required>
              </div>
              <div class="col-md-5">
                <label class="form-label">Telepon</label>
                <input type="text" name="telepon" class="form-control" value="<?= $edit ? $edit['telepon'] : '' ?>" required>
              </div>
              <div class="col-md-12">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2" required><?= $edit ? $edit['alamat'] : '' ?></textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label">Kota</label>
                <input type="text" name="kota" class="form-control" value="<?= $edit ? $edit['kota'] : '' ?>" required>
              </div>
            </div>

            <div class="mt-3">
              <button type="submit" name="<?= $edit ? 'edit_penerbit' : 'add_penerbit'; ?>" class="btn btn-success">
                <?= $edit ? '💾 Update' : '➕ Tambah'; ?>
              </button>
              <?php if ($edit): ?>
                <a href="penerbit.php" class="btn btn-secondary">Batal</a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>

      <div class="card shadow-sm">
        <div class="card-header bg-info text-white">Daftar Penerbit (<?= mysqli_num_rows($result) ?>)</div>
        <div class="card-body table-responsive">
          <table class="table table-hover table-striped align-middle">
            <thead class="table-light text-center">
              <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Kota</th>
                <th>Telepon</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?= $row['id_penerbit']; ?></td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td><?= htmlspecialchars($row['kota']); ?></td>
                <td><?= htmlspecialchars($row['telepon']); ?></td>
                <td class="text-center">
                  <a href="penerbit.php?edit_penerbit=<?= $row['id_penerbit']; ?>" class="btn btn-sm btn-warning">Edit</a>
                  <a href="penerbit.php?delete_penerbit=<?= $row['id_penerbit']; ?>" class="btn btn-sm btn-danger"
                     onclick="return confirm('Hapus penerbit <?= htmlspecialchars($row['nama']); ?>?')">Hapus</a>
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
