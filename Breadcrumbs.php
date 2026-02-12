<?php
// Dapatkan nama file aktif
$currentPage = basename($_SERVER['PHP_SELF']);

// Tentukan label untuk tiap halaman
$pages = [
    'Home.php' => 'Beranda',
    'Tabel.php' => 'Tabel Data Mahasiswa',
    'Form.php'  => 'Input Data Mahasiswa'
];
?>

<nav aria-label="breadcrumbs">
  <ol class="breadcrumb bg-light p-3 rounded shadow-sm mb-3">
    <?php
    // Urutan breadcrumbs tetap sama untuk semua halaman
    foreach ($pages as $file => $label) {
        if ($file === $currentPage) {
            // Halaman aktif -> tidak bisa diklik
            echo "<li class='breadcrumb-item active' aria-current='page'>$label</li>";
        } else {
            // Halaman lain -> bisa diklik
            echo "<li class='breadcrumb-item'><a href='$file' class='text-decoration-none'>$label</a></li>";
        }
    }
    ?>
  </ol>
</nav>