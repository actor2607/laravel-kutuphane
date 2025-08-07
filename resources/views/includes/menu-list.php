<?php
$rol = $_SESSION['kullanici_rolu'] ?? 'ogrenci'; // Örn: ogrenci, ogretmen, admin
$menu_json_path = __DIR__ . '/../assets/json/menu/menu.json'; // ✅ düzeltildi
$menu_data = json_decode(file_get_contents($menu_json_path), true);

if (!isset($menu_data[$rol])) {
  echo '<li class="pc-item">
  <a href="../dashboard/finance.html" class="pc-link">
    <span class="pc-micon"><i class="ti ti-trending-up"></i></span>
    <span class="pc-mtext" data-i18n="Evaluations">Değerlendirmeler</span>
  </a>
</li>';
  return;
}

foreach ($menu_data[$rol] as $menu) {
  if ($menu['type'] === 'item') {
    echo '<li class="pc-item">
            <a href="' . htmlspecialchars($menu['href']) . '" class="pc-link">
              <span class="pc-micon"><i class="' . htmlspecialchars($menu['icon']) . '"></i></span>
              <span class="pc-mtext" data-i18n="' . htmlspecialchars($menu['i18n']) . '">' . htmlspecialchars($menu['text']) . '</span>
            </a>
          </li>';
  } elseif ($menu['type'] === 'caption') {
    echo '<li class="pc-item pc-caption">
            <label data-i18n="' . htmlspecialchars($menu['i18n']) . '">' . htmlspecialchars($menu['text']) . '</label>
            <i class="' . htmlspecialchars($menu['icon']) . '"></i>
          </li>';
  }
}
?>
