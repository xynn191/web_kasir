<?php
// user.php
require_once 'db.php';

// >>> TAMBAHKAN KEAMANAN DI SINI <<<
// Cek apakah user yang login adalah admin. Jika bukan, redirect ke dashboard.
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    $_SESSION['error'] = "Akses ditolak! Anda tidak memiliki izin untuk mengakses halaman ini.";
    header("Location: index.php?page=dashboard");
    exit(); // Hentikan eksekusi skrip
}

 $users = $conn->query("SELECT id, username, level FROM registrasi ORDER BY username ASC");
?>
<h2>Manajemen User</h2>
<a href="index.php?page=user_action&act=add" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Tambah User</a>
<?php if (isset($_SESSION['success'])) { echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>'; unset($_SESSION['success']); } ?>
<?php if (isset($_SESSION['error'])) { echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>'; unset($_SESSION['error']); } ?>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Level</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; while($row = $users->fetch_assoc()): ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['username']; ?></td>
            <td><?php echo ucfirst($row['level']); ?></td>
            <td>
                <a href="index.php?page=user_action&act=edit&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                <?php if ($row['id'] != $_SESSION['user_id']): // Cegah user menghapus akunnya sendiri ?>
                <a href="index.php?page=user_action&act=delete&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus user ini?')"><i class="bi bi-trash"></i> Hapus</a>
                <?php else: ?>
                <span class="text-muted">Anda</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>