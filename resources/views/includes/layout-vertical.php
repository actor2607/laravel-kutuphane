
<!-- [ Pre-loader ] start -->
<div class="loader-bg">
  <div class="loader-track">
    <div class="loader-fill"></div>
  </div>
</div>
<!-- [ Pre-loader ] End -->
<!-- [ Sidebar Menu ] start -->
<nav class="pc-sidebar">
  <div class="navbar-wrapper">
   <div class="m-header">
      <a href="index.php" class="b-brand text-primary">
        <!-- ========   Change your logo from here   ============ -->
    <img src="../assets/images/logo-dark.svg" alt="" class="logo logo-lg" />

      </a>
    </div>

    <div class="navbar-content">
      <ul class="pc-navbar">
       
        <?php include('menu-list.php'); ?>
        
      </ul>
      <div class="pc-navbar-card bg-primary rounded">
        <h4 class="text-white">Son Hafta Raporları</h4>
        <p class="text-white opacity-75">Raporlar anlık güncellenir</p>
        <a href="#" target="_blank" class="btn btn-light text-primary">
          İncele
        </a>
      </div>
      <div class="w-100 text-center">
        <div class="badge theme-version badge rounded-pill bg-light text-dark f-12"></div>
      </div>
    </div>
  </div>
</nav>
<!-- [ Sidebar Menu ] end -->

<!-- [ Header Topbar ] start -->
<header class="pc-header">
  <div class="header-wrapper">
<?php include('header-content.php'); ?>
 </div>
</header>
<!-- [ Header ] end -->