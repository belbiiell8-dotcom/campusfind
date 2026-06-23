<?php
$pageTitle = 'Kelola Pengguna';
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/navbar.php';
?>

<div class="container my-5">
    <div class="row">
        <!-- Sidebar Menu -->
        <div class="col-lg-3">
            <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
        </div>
        
        <!-- Main Panel -->
        <div class="col-lg-9">
            <div class="card main-card border-0 rounded p-4">
                <h5 class="fw-bold mb-4">Pengguna Sistem Terintegrasi</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-secondary small border-0">
                                <th>User ID</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Tanggal Registrasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                                <tr class="border-bottom">
                                    <td><code>#<?php echo $u['user_id']; ?></code></td>
                                    <td><strong><?php echo htmlspecialchars($u['full_name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                                    <td>
                                        <span class="badge <?php echo ($u['role'] === 'admin') ? 'bg-primary' : 'bg-secondary'; ?>">
                                            <?php echo ucfirst($u['role']); ?>
                                        </span>
                                    </td>
                                    <td><small class="text-muted"><?php echo date('d M Y H:i', strtotime($u['created_at'])); ?></small></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
