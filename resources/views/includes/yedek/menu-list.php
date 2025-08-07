<?php if ($rol === 'ogretmen'): ?>
<li class="pc-item">
  <a href="index.php" class="pc-link">
    <span class="pc-micon"><i class="ti ti-home"></i></span>
    <span class="pc-mtext" data-i18n="Home">Anasayfa</span>
  </a>
</li>
<li class="pc-item pc-caption">
  <label data-i18n="Personal">Kişisel</label>
  <i class="ti ti-dashboard"></i>
</li>
<li class="pc-item">
  <a href="../dashboard/index.html" class="pc-link">
    <span class="pc-micon"><i class="ti ti-clock"></i></span>
    <span class="pc-mtext" data-i18n="Weekly Plan">Haftalık Plan</span>
  </a>
</li>
<li class="pc-item">
  <a href="../dashboard/analytics.html" class="pc-link">
    <span class="pc-micon"><i class="ti ti-calendar-stats"></i></span>
    <span class="pc-mtext" data-i18n="My Agenda">Ajandam</span>
  </a>
</li>
<li class="pc-item">
  <a href="../dashboard/finance.html" class="pc-link">
    <span class="pc-micon"><i class="ti ti-trending-up"></i></span>
    <span class="pc-mtext" data-i18n="Evaluations">Değerlendirmeler</span>
  </a>
</li>
<li class="pc-item pc-caption">
  <label data-i18n="Students">Öğrenciler</label>
  <i class="ti ti-users"></i>
</li>
<li class="pc-item">
  <a href="../widget/w_statistics.html" class="pc-link">
    <span class="pc-micon"><i class="ti ti-users"></i></span>
    <span class="pc-mtext" data-i18n="My Students">Öğrencilerim</span>
  </a>
</li>
<li class="pc-item">
  <a href="../widget/w_data.html" class="pc-link">
    <span class="pc-micon"><i class="ti ti-user-plus"></i></span>
    <span class="pc-mtext" data-i18n="Add/Remove Student">Öğrenci Ekle/Çıkar</span>
  </a>
</li>
<li class="pc-item">
  <a href="../widget/w_chart.html" class="pc-link">
    <span class="pc-micon"><i class="ti ti-pencil"></i></span>
    <span class="pc-mtext" data-i18n="Add/Remove Homework">Ödev Ekle/Çıkar</span>
  </a>
</li>

<li class="pc-item pc-caption">
  <label data-i18n="Application">Uygulamalar</label>
  <i class="ti ti-layout-kanban"></i>
</li>
<li class="pc-item pc-hasmenu">
  <a href="#!" class="pc-link">
    <span class="pc-micon"><i class="ti ti-vocabulary"></i></span>
    <span class="pc-mtext" data-i18n="Prepare Test">Test Hazırla</span>   
  </a>
 </li>
<li class="pc-item pc-hasmenu">
  <a href="#!" class="pc-link">
    <span class="pc-micon"><i class="ti ti-layout-grid-add"></i></span>
    <span class="pc-mtext" data-i18n="Add/Remove Resource">Kaynak Ekle/Çıkar</span>   
  </a> 
</li>
<li class="pc-item">
  <a href="../application/chat.html" class="pc-link">
    <span class="pc-micon"><i class="ti ti-share"></i></span>
    <span class="pc-mtext" data-i18n="Resource Sharing">Kaynak Paylaşımı</span>
  </a>
</li>
<li class="pc-item">
  <a href="../application/kanban.html" class="pc-link">
    <span class="pc-micon"><i class="ti ti-notes"></i></span>
    <span class="pc-mtext" data-i18n="My Notebook">Not Defterim</span>
  </a>
</li>
<li class="pc-item">
  <a href="../application/mail.html" class="pc-link">
    <span class="pc-micon"><i class="ti ti-device-tv"></i></span>
    <span class="pc-mtext" data-i18n="Live Lesson">Canlı Ders</span>
  </a>
</li>




<?php elseif ($rol === 'ogrenci'): ?>
<li class="pc-item">
  <a href="index.php" class="pc-link">
    <span class="pc-micon"><i class="ti ti-home"></i></span>
    <span class="pc-mtext" data-i18n="Home">Anasayfa</span>
  </a>
</li>
<li class="pc-item pc-caption">
  <label data-i18n="Personal">Kişisel</label>
  <i class="ti ti-dashboard"></i>
</li>
<li class="pc-item">
  <a href="../dashboard/index.html" class="pc-link">
    <span class="pc-micon"><i class="ti ti-clock"></i></span>
    <span class="pc-mtext" data-i18n="Weekly Plan">Haftalık Plan</span>
  </a>
</li>
<li class="pc-item">
  <a href="../dashboard/analytics.html" class="pc-link">
    <span class="pc-micon"><i class="ti ti-calendar-stats"></i></span>
    <span class="pc-mtext" data-i18n="My Agenda">Ajandam</span>
  </a>
</li>
<li class="pc-item">
  <a href="../dashboard/finance.html" class="pc-link">
    <span class="pc-micon"><i class="ti ti-trending-up"></i></span>
    <span class="pc-mtext" data-i18n="Evaluations">Değerlendirmeler</span>
  </a>
</li>


<?php else: ?>
    <li class="pc-item"><a href="giris.php" class="pc-link">🔐 Giriş Yap</a></li>
  <?php endif; ?>

