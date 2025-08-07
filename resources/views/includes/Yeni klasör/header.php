<?php
// header.php
// Oturum kontrolü yapılabilir
session_start();

// Kullanıcının rolü tanımlı mı?
$role = $_SESSION['role'] ?? 'guest';

// Dosya yolu bazlı include işlemleri için ayar
$basePath = dirname($_SERVER['PHP_SELF']);
?>

<!-- HEAD CSS DOSYALARI -->
<!-- Google Fonts -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" id="main-font-link" />
<!-- Icon fontları -->
<link rel="stylesheet" href="<?= $basePath ?>/assets/fonts/phosphor/duotone/style.css" />
<link rel="stylesheet" href="<?= $basePath ?>/assets/fonts/tabler-icons.min.css" />
<link rel="stylesheet" href="<?= $basePath ?>/assets/fonts/feather.css" />
<link rel="stylesheet" href="<?= $basePath ?>/assets/fonts/fontawesome.css" />
<link rel="stylesheet" href="<?= $basePath ?>/assets/fonts/material.css" />
<!-- Tema CSS -->
<link rel="stylesheet" href="<?= $basePath ?>/assets/css/style.css" id="main-style-link" />
<link rel="stylesheet" href="<?= $basePath ?>/assets/css/style-preset.css" />

<!-- HEADER HTML -->
<header class="pc-header">
  <div class="header-wrapper">
    <!-- Mobil Menü -->
    <div class="me-auto pc-mob-drp">
      <ul class="list-unstyled">
        <li class="pc-h-item header-mobile-collapse">
          <a href="#" class="pc-head-link head-link-secondary" id="sidebar-hide">
            <i class="ti ti-menu-2"></i>
          </a>
        </li>
        <!-- Arama Çubuğu -->
        <li class="pc-h-item d-none d-md-inline-flex">
          <form class="header-search">
            <i data-feather="search" class="icon-search"></i>
            <input type="search" class="form-control" placeholder="Ara..." />
            <button class="btn btn-light-secondary btn-search"><i class="ti ti-adjustments-horizontal"></i></button>
          </form>
        </li>
      </ul>
    </div>

    <!-- Sağ Menü -->
    <div class="ms-auto">
      <ul class="list-unstyled">

        <!-- Bildirim -->
        <li class="dropdown pc-h-item">
          <a class="pc-head-link head-link-secondary dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#">
            <i class="ti ti-bell"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-end pc-h-dropdown">
            <h5 class="px-3 pt-3">Bildirimler</h5>
            <div class="dropdown-divider"></div>
            <div class="px-3 py-2">
              <p class="text-muted m-0">Yeni bildiriminiz yok</p>
            </div>
          </div>
        </li>

        <!-- Kullanıcı -->
        <li class="dropdown pc-h-item header-user-profile">
          <a class="pc-head-link head-link-primary dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#">
            <img src="<?= $basePath ?>/assets/images/user/avatar-2.jpg" alt="user-image" class="user-avtar" />
            <span><i class="ti ti-settings"></i></span>
          </a>
          <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
            <div class="dropdown-header text-center">
              <h5 class="mb-0">
                <?php
                switch ($role) {
                    case 'admin': echo 'Yönetici'; break;
                    case 'teacher': echo 'Öğretmen'; break;
                    case 'student': echo 'Öğrenci'; break;
                    default: echo 'Misafir';
                }
                ?>
              </h5>
              <small class="text-muted"><?= $_SESSION['username'] ?? 'Ziyaretçi' ?></small>
            </div>
            <div class="dropdown-divider"></div>
            <a href="<?= $basePath ?>/account/profile.php" class="dropdown-item"><i class="ti ti-user"></i> Profilim</a>
            <a href="<?= $basePath ?>/logout.php" class="dropdown-item"><i class="ti ti-logout"></i> Çıkış Yap</a>
          </div>
        </li>
      </ul>
    </div>
  </div>
</header>
