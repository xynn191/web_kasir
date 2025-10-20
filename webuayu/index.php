<?php
session_start();
require_once 'db.php';

// Cek login
 $page = isset($_GET['page']) ? $_GET['page'] : 'login';
if ($page !== 'login' && $page !== 'login_action') {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php?page=login");
        exit();
    }
}

// Proses Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php?page=login");
    exit();
}

// >>> PERUBAAN DIMULAI DI SINI <<<
// Definisikan semua menu item dan role yang dibutuhkan untuk melihatnya
 $menu_items = [
    'produk'     => ['title' => 'Produk', 'icon' => 'bi-box', 'role' => null], // null = semua user yang login bisa lihat
    'pelanggan'  => ['title' => 'Pelanggan', 'icon' => 'bi-people', 'role' => null],
    'transaksi'  => ['title' => 'Transaksi', 'icon' => 'bi-cart', 'role' => null],
    'laporan'    => ['title' => 'Laporan Stok', 'icon' => 'bi-file-earmark-text', 'role' => null],
    'user'       => ['title' => 'Manajemen User', 'icon' => 'bi-person-gear', 'role' => 'admin'], // Hanya admin
];
// >>> PERUBAAN SELESAI DI SINI <<<

// Header HTML
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
    <?php if (isset($_SESSION['user_id'])): ?>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php?page=dashboard">Sistem Penjualan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <?php
                    // >>> PERUBAAN DIMULAI DI SINI <<<
                    // Tampilkan menu berdasarkan definisi array dan level user
                    foreach ($menu_items as $page_key => $item) {
                        $can_see = false;
                        if ($item['role'] === null) {
                            $can_see = true; // Semua user yang login bisa lihat
                        } elseif (isset($_SESSION['level']) && $_SESSION['level'] === $item['role']) {
                            $can_see = true; // User memiliki role yang sesuai
                        }

                        if ($can_see) {
                            echo '<li class="nav-item">';
                            echo '<a class="nav-link" href="index.php?page=' . $page_key . '">';
                            echo '<i class="bi ' . $item['icon'] . '"></i> ' . $item['title'];
                            echo '</a>';
                            echo '</li>';
                        }
                    }
                    // >>> PERUBAAN SELESAI DI SINI <<<
                    ?>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="bi bi-person-circle"></i> <?php echo $_SESSION['username']; ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?logout=true"><i class="bi bi-box-arrow-right"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <?php endif; ?>

    <div class="container mt-4">
        <?php
        // Router untuk memuat halaman (tidak berubah)
        switch ($page) {
            case 'login':
                require_once 'login.php';
                break;
            case 'login_action':
                require_once 'login_action.php';
                break;
            case 'dashboard':
                require_once 'dashboard.php';
                break;
            case 'produk':
                require_once 'produk.php';
                break;
            case 'produk_action':
                require_once 'produk_action.php';
                break;
            case 'pelanggan':
                require_once 'pelanggan.php';
                break;
            case 'pelanggan_action':
                require_once 'pelanggan_action.php';
                break;
            case 'transaksi':
                require_once 'transaksi.php';
                break;
            case 'transaksi_action':
                require_once 'transaksi_action.php';
                break;
            case 'struk':
                require_once 'struk.php';
                break;
            case 'laporan':
                require_once 'laporan.php';
                break;
            case 'user':
                require_once 'user.php';
                break;
            case 'user_action':
                require_once 'user_action.php';
                break;
            default:
                echo "<h1>Halaman Tidak Ditemukan</h1>";
                break;
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>