<!-- Sidebar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-light flex-column align-items-stretch vh-100 position-fixed shadow" style="width:250px;">
  <button class="navbar-toggler mx-auto my-2" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu"
    aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse flex-column" id="sidebarMenu">
    <ul class="navbar-nav flex-column w-100 px-2">

      <!-- Home -->
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active bg-primary text-white rounded' : 'text-info'; ?>" href="index.php">
          <i class="fas fa-home me-2"></i> Home
        </a>
      </li>

      <!-- Master Dropdown -->
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle d-flex align-items-center text-info fw-semibold" href="#" id="masterDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="fas fa-user-cog me-2"></i> Master
        </a>
        <ul class="dropdown-menu dropdown-menu-dark border-0 shadow-lg rounded-3 w-100" aria-labelledby="masterDropdown">
          <li>
            <a class="dropdown-item <?= basename($_SERVER['PHP_SELF']) == 'buku.php' ? 'active bg-primary text-white rounded' : ''; ?>" href="buku.php">
              <i class="fas fa-book me-2 text-primary"></i> Pengelolaan Buku
            </a>
          </li>
          <li>
            <a class="dropdown-item <?= basename($_SERVER['PHP_SELF']) == 'penerbit.php' ? 'active bg-primary text-white rounded' : ''; ?>" href="penerbit.php">
              <i class="fas fa-building me-2 text-warning"></i> Pengelolaan Penerbit
            </a>
          </li>
        </ul>
      </li>

      <!-- Pengadaan -->
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center <?= basename($_SERVER['PHP_SELF']) == 'pengadaan.php' ? 'active bg-primary text-white rounded' : 'text-info'; ?>" href="pengadaan.php">
          <i class="fas fa-boxes me-2"></i> Pengadaan
        </a>
      </li>
    </ul>
  </div>
</nav>
