<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = 'Dashboard - PT Nofo';

try {
    $totalTasks = (int)$conn->query("SELECT COUNT(*) FROM public.fieldtask")->fetchColumn();
    $totalGroups = (int)$conn->query("SELECT COUNT(*) FROM public.farmergroup")->fetchColumn();
    $totalEmployeesInAssignments = (int)$conn->query("SELECT COUNT(DISTINCT employeeid) FROM public.mengerjakan")->fetchColumn();
    $totalAssignments = (int)$conn->query("SELECT COUNT(*) FROM public.mengerjakan")->fetchColumn();

    // Mendukung label status Completed/Selesai/Done. Jika belum ada status tersebut,
    // angka tugas selesai akan tampil 0 tanpa mengubah data database.
    $completedStmt = $conn->query("SELECT COUNT(*) FROM public.fieldtask WHERE LOWER(TRIM(status)) IN ('completed', 'selesai', 'done')");
    $completedTasks = (int)$completedStmt->fetchColumn();

    $statusStmt = $conn->query("SELECT status, COUNT(*) AS jumlah FROM public.fieldtask GROUP BY status ORDER BY status");
    $statusStats = $statusStmt->fetchAll(PDO::FETCH_ASSOC);

    $recentStmt = $conn->query("SELECT taskid, jenistugas, lokasi, status, prioritas, tglpenugasan FROM public.fieldtask ORDER BY tglpenugasan DESC, taskid DESC LIMIT 5");
    $recentTasks = $recentStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log('Dashboard query error: ' . $e->getMessage());
    http_response_code(500);
    exit('Dashboard gagal memuat data. Periksa koneksi database dan struktur tabel.');
}

$maxStatusCount = 1;
foreach ($statusStats as $item) {
    $maxStatusCount = max($maxStatusCount, (int)$item['jumlah']);
}
include __DIR__ . '/layout/header.php';
?>

<main class="page-wrap">
    <div class="page-heading">
        <h1>Dashboard Operasional PT Nofo</h1>
        <p>Ringkasan pengelolaan Field Task, kelompok tani, dan penugasan karyawan.</p>
    </div>

    <section class="stat-grid" aria-label="Ringkasan statistik">
        <article class="stat-card">
            <div class="stat-label">Total Field Task</div>
            <div class="stat-value"><?= number_format($totalTasks) ?></div>
            <div class="stat-note">Seluruh tugas yang tercatat</div>
        </article>
        <article class="stat-card">
            <div class="stat-label">Tugas Selesai</div>
            <div class="stat-value"><?= number_format($completedTasks) ?></div>
            <div class="stat-note">Status Completed / Selesai / Done</div>
        </article>
        <article class="stat-card">
            <div class="stat-label">Kelompok Tani</div>
            <div class="stat-value"><?= number_format($totalGroups) ?></div>
            <div class="stat-note">Kelompok tani terdaftar</div>
        </article>
        <article class="stat-card">
            <div class="stat-label">Karyawan Terlibat</div>
            <div class="stat-value"><?= number_format($totalEmployeesInAssignments) ?></div>
            <div class="stat-note">Karyawan unik pada tabel penugasan</div>
        </article>
    </section>

    <section class="dashboard-grid">
        <div class="panel">
            <h2>Jumlah Field Task berdasarkan Status</h2>
            <?php if (!$statusStats): ?>
                <div class="empty-state">Belum ada data Field Task.</div>
            <?php else: ?>
                <?php foreach ($statusStats as $item):
                    $count = (int)$item['jumlah'];
                    $width = (int)round(($count / $maxStatusCount) * 100);
                ?>
                    <div class="status-row">
                        <div class="status-meta">
                            <span><?= htmlspecialchars($item['status'] ?? 'Tidak diketahui') ?></span>
                            <strong><?= number_format($count) ?></strong>
                        </div>
                        <div class="bar-track">
                            <div class="bar-fill" style="width: <?= $width ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            <div class="stat-note">Grafik batang dihitung langsung dari data pada tabel fieldtask.</div>
        </div>

        <div class="panel">
            <h2>Ringkasan Penugasan</h2>
            <div class="status-row">
                <div class="status-meta"><span>Total penugasan karyawan</span><strong><?= number_format($totalAssignments) ?></strong></div>
            </div>
            <div class="status-row">
                <div class="status-meta"><span>Karyawan unik yang ditugaskan</span><strong><?= number_format($totalEmployeesInAssignments) ?></strong></div>
            </div>
            <div class="status-row">
                <div class="status-meta"><span>Rasio tugas selesai</span><strong><?= $totalTasks > 0 ? number_format(($completedTasks / $totalTasks) * 100, 1) : '0.0' ?>%</strong></div>
                <div class="bar-track">
                    <div class="bar-fill" style="width: <?= $totalTasks > 0 ? min(100, (int)round(($completedTasks / $totalTasks) * 100)) : 0 ?>%"></div>
                </div>
            </div>
            <div class="quick-links">
                <a class="btn" href="fieldtask/index.php">Lihat Field Task</a>
                <a class="btn" href="assignment/index.php">Penugasan Karyawan</a>
            </div>
        </div>
    </section>

    <section class="panel" style="margin-top:18px;">
        <h2>Field Task Terbaru</h2>
        <?php if (!$recentTasks): ?>
            <div class="empty-state">Belum ada Field Task yang tercatat.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead><tr><th>Task ID</th><th>Jenis Tugas</th><th>Lokasi</th><th>Tanggal Penugasan</th><th>Status</th><th>Prioritas</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentTasks as $task): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($task['taskid']) ?></strong></td>
                            <td><?= htmlspecialchars($task['jenistugas']) ?></td>
                            <td><?= htmlspecialchars($task['lokasi']) ?></td>
                            <td><?= htmlspecialchars($task['tglpenugasan']) ?></td>
                            <td><span class="badge-status"><?= htmlspecialchars($task['status']) ?></span></td>
                            <td><?= htmlspecialchars($task['prioritas']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php include __DIR__ . '/layout/footer.php'; ?>
